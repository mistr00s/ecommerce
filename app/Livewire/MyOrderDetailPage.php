<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\Title;
use App\Models\OrderItem;
use App\Models\Address;
use App\Models\Order;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

#[Title('Order Detail')]
class MyOrderDetailPage extends Component
{
    public $order_id;
    public $order_items;
    public $address;
    public $order;

    public function mount($order_id)
    {
        $this->order_id = $order_id;

        // Load the order first and check access
        $this->order = Order::find($order_id);

        // Abort if order doesn't exist or doesn't belong to current user
        if (!$this->order || $this->order->user_id !== auth()->id()) {
            abort(404);
        }

        // Load the order items
        $this->order_items = OrderItem::with('product')
            ->where('order_id', $order_id)
            ->get();

        // Load the address
        $this->address = Address::where('order_id', $order_id)->first();

        // Abort if address is missing (order data is corrupted/deleted)
        if (!$this->address) {
            abort(404);
        }
    }

    public function render()
    {
        return view('livewire.my-order-detail-page');
    }
}
