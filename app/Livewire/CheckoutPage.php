<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Order;
use App\Mail\OrderPlaced;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Livewire\Attributes\Title;
use App\Helpers\CartManagement;
use App\Models\Address;
use Midtrans\Config;
use Midtrans\Snap;

#[Title('Checkout')]
class CheckoutPage extends Component {

    public $first_name;
    public $last_name;
    public $phone;
    public $street_address;
    public $zip_code;
    public $payment_method = 'midtrans'; // default

    public $provinces = [];
    public $cities = [];
    public $districts = [];
    public $sub_districts = [];

    public $selected_province = '';
    public $selected_city = '';
    public $selected_district = '';
    public $selected_sub_district = '';

    public $province_name = '';
    public $city_name = '';
    public $district_name = '';
    public $sub_district_name = '';

    public $shipping_options = [];
    public $selected_courier = '';
    public $selected_courier_name = '';
    public $selected_shipping_service = '';
    public $shipping_cost = 0;

    public function mount() {
        $cart_items = CartManagement::getCartItemsFromCookie();
        if (count($cart_items) == 0) {
            return redirect('/products');
        }
        $this->loadProvinces();
    }

    private function apiHeaders() {
        return ['key' => env('RAJAONGKIR_API_KEY')];
    }

    public function loadProvinces() {
        try {
            $this->provinces = Cache::remember('rajaongkir_provinces', 60 * 24 * 7, function () {
                $response = Http::timeout(15)
                    ->withHeaders($this->apiHeaders())
                    ->get('https://rajaongkir.komerce.id/api/v1/destination/province');
                return $response->json()['data'] ?? [];
            });
        } catch (\Exception $e) {
            $this->provinces = [];
        }
    }

    public function updatedSelectedProvince($value) {
        $this->reset(['cities', 'districts', 'sub_districts',
                    'selected_city', 'selected_district', 'selected_sub_district',
                    'shipping_options', 'shipping_cost', 'selected_courier',
                    'selected_shipping_service']);

        $province = collect($this->provinces)->firstWhere('id', $value);
        $this->province_name = $province['name'] ?? '';

        if ($value) {
            try {
                $this->cities = Cache::remember("rajaongkir_cities_{$value}", 60 * 24 * 7, function () use ($value) {
                    $response = Http::timeout(15)
                        ->withHeaders($this->apiHeaders())
                        ->get("https://rajaongkir.komerce.id/api/v1/destination/city/{$value}");
                    return $response->json()['data'] ?? [];
                });
            } catch (\Exception $e) {
                $this->cities = [];
            }
        }
    }

    public function updatedSelectedCity($value) {
        $this->reset(['districts', 'sub_districts',
                       'selected_district', 'selected_sub_district',
                       'shipping_options', 'shipping_cost', 'selected_courier',
                       'selected_shipping_service']);

        $city = collect($this->cities)->firstWhere('id', $value);
        $this->city_name = $city['name'] ?? '';

        if ($value) {
            try {
                $this->districts = Cache::remember("rajaongkir_districts_{$value}", 60 * 24 * 7, function () use ($value) {
                    $response = Http::timeout(15)
                        ->withHeaders($this->apiHeaders())
                        ->get("https://rajaongkir.komerce.id/api/v1/destination/district/{$value}");
                    return $response->json()['data'] ?? [];
                });
            } catch (\Exception $e) {
                $this->districts = [];
            }
        }
    }

    public function updatedSelectedDistrict($value) {
        $this->reset(['sub_districts', 'selected_sub_district',
                    'shipping_options', 'shipping_cost', 'selected_courier',
                    'selected_shipping_service']);

        $district = collect($this->districts)->firstWhere('id', $value);
        $this->district_name = $district['name'] ?? '';

        if ($value) {
            try {
                $this->sub_districts = Cache::remember("rajaongkir_subdistricts_{$value}", 60 * 24 * 7, function () use ($value) {
                    $response = Http::timeout(15)
                        ->withHeaders($this->apiHeaders())
                        ->get("https://rajaongkir.komerce.id/api/v1/destination/sub-district/{$value}");
                    return $response->json()['data'] ?? [];
                });
            } catch (\Exception $e) {
                $this->sub_districts = [];
            }
        }
    }

    public function updatedSelectedSubDistrict($value) {
        $this->reset(['shipping_options', 'shipping_cost',
                    'selected_courier', 'selected_shipping_service']);

        $sub = collect($this->sub_districts)->firstWhere('id', $value);
        $this->sub_district_name = $sub['name'] ?? '';
    }

    public function updatedSelectedCourier($value) {
        $couriers = [
            'jne'  => 'JNE',
            'pos'  => 'POS Indonesia',
            'tiki' => 'TIKI',
        ];
        $this->selected_courier_name = $couriers[$value] ?? $value;
        $this->getShippingCost();
    }

    private function shouldShowService(string $service, int $total_weight_gram): bool {
        $service = strtoupper(trim($service));

        $always_hidden = [
            'T60', 'T25', 'T15',
            'PAKETPOS DANGEROUS GOODS',
            'PAKETPOS VALUABLE GOODS',
        ];
        if (in_array($service, $always_hidden)) return false;

        if ($service === 'JTR>200') return $total_weight_gram > 200000;
        if ($service === 'JTR>130') return $total_weight_gram > 130000;
        if ($service === 'JTR<130') return $total_weight_gram >= 10000 && $total_weight_gram <= 130000;
        if ($service === 'JTR')     return $total_weight_gram >= 10000;
        if ($service === 'TRC')     return $total_weight_gram >= 10000;
        if ($service === 'POS KARGO') return $total_weight_gram >= 10000;

        return true;
    }

    public function getShippingCost() {
        $this->shipping_options          = [];
        $this->shipping_cost             = 0;
        $this->selected_shipping_service = '';

        if (!$this->selected_district || !$this->selected_courier) return;

        $cart_items   = CartManagement::getCartItemsFromCookie();
        $total_weight = 0;
        foreach ($cart_items as $item) {
            $product      = \App\Models\Product::find($item['product_id']);
            $weight       = (!empty($product->weight) && $product->weight > 0)
                            ? $product->weight : 1000;
            $total_weight += $weight * $item['quantity'];
        }

        try {
            $response = Http::timeout(15)
                ->withHeaders($this->apiHeaders())
                ->asForm()
                ->post('https://rajaongkir.komerce.id/api/v1/calculate/district/domestic-cost', [
                    'origin'      => env('RAJAONGKIR_ORIGIN', ''),
                    'destination' => $this->selected_district,
                    'weight'      => $total_weight,
                    'courier'     => $this->selected_courier,
                ]);

            $data = $response->json()['data'] ?? [];

            foreach ($data as $item) {
                if (isset($item['service'])) {
                    if (!$this->shouldShowService($item['service'], $total_weight)) continue;

                    $this->shipping_options[] = [
                        'service'     => $item['service'],
                        'description' => $item['description'] ?? '',
                        'cost'        => $item['cost'] ?? 0,
                        'etd'         => $item['etd'] ?? '-',
                    ];
                } elseif (isset($item['costs'])) {
                    foreach ($item['costs'] as $cost) {
                        if (!$this->shouldShowService($cost['service'], $total_weight)) continue;

                        $this->shipping_options[] = [
                            'service'     => $cost['service'],
                            'description' => $cost['description'] ?? '',
                            'cost'        => $cost['cost'][0]['value'] ?? 0,
                            'etd'         => $cost['cost'][0]['etd'] ?? '-',
                        ];
                    }
                }
            }
        } catch (\Exception $e) {
            \Log::error('RajaOngkir Error: ' . $e->getMessage());
            $this->shipping_options = [];
        }
    }

    public function selectShipping($service, $cost) {
        $this->selected_shipping_service = $service;
        $this->shipping_cost             = $cost;
    }

    public function placeOrder() {
    $this->validate([
        'first_name'                => 'required',
        'last_name'                 => 'required',
        'phone'                     => 'required',
        'street_address'            => 'required',
        'zip_code'                  => 'required',
        'selected_province'         => 'required',
        'selected_city'             => 'required',
        'selected_district'         => 'required',
        'selected_sub_district'     => 'required',
        'selected_courier'          => 'required',
        'selected_shipping_service' => 'required',
    ]);

    $cart_items  = CartManagement::getCartItemsFromCookie();
    $grand_total = CartManagement::calculateGrandTotal($cart_items);
    $final_total = (int) ($grand_total + $this->shipping_cost); // ← cast integer

    $order                  = new Order();
    $order->user_id         = auth()->user()->id;
    $order->grand_total     = $final_total;
    $order->payment_method  = 'midtrans';
    $order->payment_status  = 'pending';
    $order->status          = 'new';
    $order->currency        = 'idr';
    $order->shipping_amount = $this->shipping_cost;
    $order->shipping_method = strtoupper($this->selected_courier) . ' - ' . $this->selected_shipping_service;
    $order->notes           = 'Order placed by ' . auth()->user()->name;
    $order->save();

    $address                 = new Address();
    $address->order_id       = $order->id;
    $address->first_name     = $this->first_name;
    $address->last_name      = $this->last_name;
    $address->phone          = $this->phone;
    $address->street_address = $this->street_address;
    $address->city           = $this->city_name . ', ' . $this->district_name . ', ' . $this->sub_district_name;
    $address->state          = $this->province_name;
    $address->zip_code       = $this->zip_code;
    $address->save();

    $order->items()->createMany($cart_items);
    CartManagement::clearCartItems();
    Mail::to(request()->user())->send(new OrderPlaced($order));

    // Midtrans config
    Config::$serverKey    = env('MIDTRANS_SERVER_KEY');
    Config::$isProduction = env('MIDTRANS_IS_PRODUCTION', false);
    Config::$isSanitized  = true;
    Config::$is3ds        = true;

    // item_details dengan name max 50 karakter & price integer
    $item_details = [];
    foreach ($cart_items as $item) {
        $item_details[] = [
            'id'       => (string) $item['product_id'],
            'price'    => (int) $item['unit_amount'],        // ← integer
            'quantity' => (int) $item['quantity'],
            'name'     => substr($item['name'], 0, 50),      // ← max 50 karakter
        ];
    }

    if ($this->shipping_cost > 0) {
        $item_details[] = [
            'id'       => 'SHIPPING',
            'price'    => (int) $this->shipping_cost,        // ← integer
            'quantity' => 1,
            'name'     => substr('Ongkir ' . strtoupper($this->selected_courier) . ' ' . $this->selected_shipping_service, 0, 50), // ← max 50 karakter
        ];
    }

    // Pastikan total item_details == gross_amount
    $calculated_total = (int) collect($item_details)->sum(fn($i) => $i['price'] * $i['quantity']);
    if ($calculated_total !== $final_total) {
        $item_details[] = [
            'id'       => 'ADJ',
            'price'    => $final_total - $calculated_total,
            'quantity' => 1,
            'name'     => 'Adjustment',
        ];
    }

    $params = [
        'transaction_details' => [
            'order_id'     => 'PRANA-' . $order->id,
            'gross_amount' => $final_total,                  // ← sudah integer
        ],
        'customer_details' => [
            'first_name' => $this->first_name,
            'last_name'  => $this->last_name,
            'email'      => auth()->user()->email,
            'phone'      => $this->phone,
        ],
        'item_details'     => $item_details,
        'callbacks' => [
            'finish' => route('success'),
            'error'  => route('cancel'),
            'cancel' => route('cancel'),
        ],
    ];

    $transaction = Snap::createTransaction($params);
    return redirect()->away($transaction->redirect_url);
}

    public function render() {
        $cart_items  = CartManagement::getCartItemsFromCookie();
        $grand_total = CartManagement::calculateGrandTotal($cart_items);
        return view('livewire.checkout-page', [
            'cart_items'  => $cart_items,
            'grand_total' => $grand_total,
        ]);
    }
}