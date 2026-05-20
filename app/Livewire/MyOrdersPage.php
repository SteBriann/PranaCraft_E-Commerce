<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\Title;
use App\Models\Order;

#[Title('My Orders')]
class MyOrdersPage extends Component
{
    public function render() {
        $my_orders = Order::where('user_id', auth()->id())->latest()->paginate(10);
        return view('livewire.my-orders-page', [
            'orders' => $my_orders,
        ]);
    }
}
