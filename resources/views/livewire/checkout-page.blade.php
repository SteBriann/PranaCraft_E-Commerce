<div class="w-full max-w-[85rem] py-10 px-4 sm:px-6 lg:px-8 mx-auto">
    <h1 class="text-2xl font-bold text-gray-800 dark:text-white mb-4">Checkout</h1>

    <form wire:submit.prevent='placeOrder'>
    <div class="grid grid-cols-12 gap-4">

        {{-- LEFT --}}
        <div class="md:col-span-12 lg:col-span-8 col-span-12">
            <div class="bg-white rounded-xl shadow p-4 sm:p-7 dark:bg-slate-900">

                <h2 class="text-xl font-bold underline text-gray-700 dark:text-white mb-4">Shipping Address</h2>

                {{-- First & Last Name --}}
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-gray-700 dark:text-white mb-1">First Name</label>
                        <input wire:model='first_name' type="text"
                            class="w-full rounded-lg border py-2 px-3 dark:bg-gray-700 dark:text-white dark:border-none @error('first_name') border-red-500 @enderror">
                        @error('first_name') <div class="text-red-500 text-sm">{{ $message }}</div> @enderror
                    </div>
                    <div>
                        <label class="block text-gray-700 dark:text-white mb-1">Last Name</label>
                        <input wire:model='last_name' type="text"
                            class="w-full rounded-lg border py-2 px-3 dark:bg-gray-700 dark:text-white dark:border-none @error('last_name') border-red-500 @enderror">
                        @error('last_name') <div class="text-red-500 text-sm">{{ $message }}</div> @enderror
                    </div>
                </div>

                {{-- Phone --}}
                <div class="mt-4">
                    <label class="block text-gray-700 dark:text-white mb-1">Phone</label>
                    <input wire:model='phone' type="text"
                        class="w-full rounded-lg border py-2 px-3 dark:bg-gray-700 dark:text-white dark:border-none @error('phone') border-red-500 @enderror">
                    @error('phone') <div class="text-red-500 text-sm">{{ $message }}</div> @enderror
                </div>

                {{-- Street Address --}}
                <div class="mt-4">
                    <label class="block text-gray-700 dark:text-white mb-1">Street Address</label>
                    <input wire:model='street_address' type="text"
                        class="w-full rounded-lg border py-2 px-3 dark:bg-gray-700 dark:text-white dark:border-none @error('street_address') border-red-500 @enderror">
                    @error('street_address') <div class="text-red-500 text-sm">{{ $message }}</div> @enderror
                </div>

                {{-- Provinsi --}}
                <div class="mt-4">
                    <label class="block text-gray-700 dark:text-white mb-1">Provinsi</label>
                    <select wire:model.live='selected_province'
                        class="w-full rounded-lg border py-2 px-3 dark:bg-gray-700 dark:text-white dark:border-none @error('selected_province') border-red-500 @enderror">
                        <option value="">-- Pilih Provinsi --</option>
                        @foreach ($provinces as $province)
                            <option value="{{ $province['id'] }}">{{ $province['name'] }}</option>
                        @endforeach
                    </select>
                    @error('selected_province') <div class="text-red-500 text-sm">{{ $message }}</div> @enderror
                </div>

                {{-- Kota --}}
                <div class="mt-4">
                    <label class="block text-gray-700 dark:text-white mb-1">Kota</label>
                    <select wire:model.live='selected_city'
                        class="w-full rounded-lg border py-2 px-3 dark:bg-gray-700 dark:text-white dark:border-none @error('selected_city') border-red-500 @enderror"
                        {{ empty($cities) ? 'disabled' : '' }}>
                        <option value="">-- Pilih Kota --</option>
                        @foreach ($cities as $city)
                            <option value="{{ $city['id'] }}">{{ $city['name'] }}</option>
                        @endforeach
                    </select>
                    @error('selected_city') <div class="text-red-500 text-sm">{{ $message }}</div> @enderror
                </div>

                {{-- Kecamatan --}}
                <div class="mt-4">
                    <label class="block text-gray-700 dark:text-white mb-1">Kecamatan</label>
                    <select wire:model.live='selected_district'
                        class="w-full rounded-lg border py-2 px-3 dark:bg-gray-700 dark:text-white dark:border-none @error('selected_district') border-red-500 @enderror"
                        {{ empty($districts) ? 'disabled' : '' }}>
                        <option value="">-- Pilih Kecamatan --</option>
                        @foreach ($districts as $district)
                            <option value="{{ $district['id'] }}">{{ $district['name'] }}</option>
                        @endforeach
                    </select>
                    @error('selected_district') <div class="text-red-500 text-sm">{{ $message }}</div> @enderror
                </div>

                {{-- Kelurahan --}}
                <div class="mt-4">
                    <label class="block text-gray-700 dark:text-white mb-1">Kelurahan</label>
                    <select wire:model.live='selected_sub_district'
                        class="w-full rounded-lg border py-2 px-3 dark:bg-gray-700 dark:text-white dark:border-none @error('selected_sub_district') border-red-500 @enderror"
                        {{ empty($sub_districts) ? 'disabled' : '' }}>
                        <option value="">-- Pilih Kelurahan --</option>
                        @foreach ($sub_districts as $sub)
                            <option value="{{ $sub['id'] }}">{{ $sub['name'] }}</option>
                        @endforeach
                    </select>
                    @error('selected_sub_district') <div class="text-red-500 text-sm">{{ $message }}</div> @enderror
                </div>

                {{-- ZIP --}}
                <div class="mt-4">
                    <label class="block text-gray-700 dark:text-white mb-1">ZIP Code</label>
                    <input wire:model='zip_code' type="text"
                        class="w-full rounded-lg border py-2 px-3 dark:bg-gray-700 dark:text-white dark:border-none @error('zip_code') border-red-500 @enderror">
                    @error('zip_code') <div class="text-red-500 text-sm">{{ $message }}</div> @enderror
                </div>

                {{-- Kurir (muncul setelah kelurahan dipilih) --}}
                @if ($selected_sub_district)
                <div class="mt-4">
                    <label class="block text-gray-700 dark:text-white mb-1">Kurir</label>
                    <select wire:model.live='selected_courier'
                        class="w-full rounded-lg border py-2 px-3 dark:bg-gray-700 dark:text-white dark:border-none @error('selected_courier') border-red-500 @enderror">
                        <option value="">-- Pilih Kurir --</option>
                        <option value="jne">JNE</option>
                        <option value="pos">POS Indonesia</option>
                        <option value="tiki">TIKI</option>
                    </select>
                    @error('selected_courier') <div class="text-red-500 text-sm">{{ $message }}</div> @enderror
                </div>
                @endif

                {{-- Loading indicator --}}
                <div wire:loading wire:target="selected_courier" class="mt-2 text-sm text-blue-500">
                    Mengambil data ongkir...
                </div>

                {{-- Opsi Layanan Pengiriman --}}
                @if (count($shipping_options) > 0)
                <div class="mt-4">
                    <label class="block text-gray-700 dark:text-white mb-2">Layanan Pengiriman</label>
                    @foreach ($shipping_options as $option)
                    <div wire:click="selectShipping('{{ $option['service'] }}', {{ $option['cost'] }})"
                        class="flex items-center justify-between p-3 border rounded-lg mb-2 cursor-pointer
                        {{ $selected_shipping_service == $option['service']
                            ? 'border-blue-600 bg-blue-50 dark:bg-gray-700'
                            : 'border-gray-200 dark:border-gray-600 hover:bg-gray-50 dark:hover:bg-gray-700' }}">
                        <div class="flex items-center gap-3">
                            <input type="radio" name="shipping_option"
                                {{ $selected_shipping_service == $option['service'] ? 'checked' : '' }}>
                            <div>
                                <div class="font-semibold text-gray-800 dark:text-white">
                                    {{ $selected_courier_name }} - {{ $option['service'] }}
                                </div>
                                <div class="text-sm text-gray-500">
                                    {{ $option['description'] }} | Est. {{ $option['etd'] }} hari
                                </div>
                            </div>
                        </div>
                        <div class="font-bold text-blue-600">
                            {{ Number::currency($option['cost'], 'IDR') }}
                        </div>
                    </div>
                    @endforeach
                </div>
                @error('selected_shipping_service')
                    <div class="text-red-500 text-sm">{{ $message }}</div>
                @enderror
                @endif

                {{-- Payment Method - hanya Midtrans --}}
                <div class="mt-6 p-4 bg-blue-50 dark:bg-gray-800 rounded-lg border border-blue-200 dark:border-gray-600">
                    <div class="flex items-center gap-3">
                        <svg class="w-6 h-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                        </svg>
                        <div>
                            <div class="font-semibold text-gray-800 dark:text-white">Pembayaran via Midtrans</div>
                            <div class="text-xs text-gray-500">Transfer Bank, QRIS, Kartu Kredit, GoPay, OVO, dll</div>
                        </div>
                    </div>
                </div>

        {{-- RIGHT --}}
        <div class="md:col-span-12 lg:col-span-4 col-span-12">

            {{-- Order Summary --}}
            <div class="bg-white rounded-xl shadow p-4 sm:p-7 dark:bg-slate-900">
                <div class="text-xl font-bold underline text-gray-700 dark:text-white mb-4">ORDER SUMMARY</div>
                <div class="flex justify-between mb-2 font-bold">
                    <span>Subtotal</span>
                    <span>{{ Number::currency($grand_total, 'IDR') }}</span>
                </div>
                <div class="flex justify-between mb-2 font-bold">
                    <span>Taxes</span>
                    <span>{{ Number::currency(0, 'IDR') }}</span>
                </div>
                <div class="flex justify-between mb-2 font-bold">
                    <span>Shipping Cost</span>
                    <span class="{{ $shipping_cost > 0 ? 'text-blue-600' : 'text-gray-400' }}">
                        {{ $shipping_cost > 0 ? Number::currency($shipping_cost, 'IDR') : 'Pilih kurir dulu' }}
                    </span>
                </div>
                <hr class="bg-slate-400 my-4 h-1 rounded">
                <div class="flex justify-between mb-2 font-bold text-lg">
                    <span>Grand Total</span>
                    <span class="text-blue-600">{{ Number::currency($grand_total + $shipping_cost, 'IDR') }}</span>
                </div>
            </div>

            {{-- Place Order Button --}}
            <button type="submit" class="bg-green-500 mt-4 w-full p-3 rounded-lg text-lg text-white hover:bg-green-600">
                <span wire:loading.remove wire:target="placeOrder">Place Order</span>
                <span wire:loading wire:target="placeOrder">Processing...</span>
            </button>

            {{-- Basket Summary --}}
            <div class="bg-white mt-4 rounded-xl shadow p-4 sm:p-7 dark:bg-slate-900">
                <div class="text-xl font-bold underline text-gray-700 dark:text-white mb-4">BASKET SUMMARY</div>
                <ul class="divide-y divide-gray-200 dark:divide-gray-700">
                    @foreach ($cart_items as $ci)
                    <li class="py-3 sm:py-4" wire:key="{{ $ci['product_id'] }}">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <img alt="{{ $ci['name'] }}" class="w-12 h-12 rounded-full object-cover"
                                    src="{{ url('storage', $ci['image']) }}">
                            </div>
                            <div class="flex-1 min-w-0 ms-4">
                                <p class="text-sm font-medium text-gray-900 truncate dark:text-white">
                                    {{ $ci['name'] }}
                                </p>
                                <p class="text-sm text-gray-500 dark:text-gray-400">
                                    Qty: {{ $ci['quantity'] }}
                                </p>
                            </div>
                            <div class="text-base font-semibold text-gray-900 dark:text-white">
                                {{ Number::currency($ci['total_amount'], 'IDR') }}
                            </div>
                        </div>
                    </li>
                    @endforeach
                </ul>
            </div>

        </div>
    </div>
    </form>
</div>