<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function create()
    {
        [$items, $total] = $this->cartItems();

        if (count($items) === 0) {
            return redirect()->route('cart.index');
        }

        return view('checkout.create', compact('items', 'total'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'address' => ['required', 'string', 'max:500'],
        ]);

        [$items, $total] = $this->cartItems();

        if (count($items) === 0) {
            return redirect()->route('cart.index');
        }

        $order = DB::transaction(function () use ($data, $items, $total) {
            $order = Order::create([
                'user_id' => auth()->id(),
                'name' => $data['name'],
                'phone' => $data['phone'],
                'address' => $data['address'],
                'total' => $total,
            ]);

            foreach ($items as $item) {
                $order->items()->create([
                    'product_id' => $item['product']->id,
                    'size' => $item['size'],
                    'quantity' => $item['quantity'],
                    'price' => $item['product']->price,
                ]);
            }

            return $order;
        });

        session()->forget('cart');
        session(['last_order_id' => $order->id]);

        return redirect()->route('order.thanks');
    }

    public function thanks()
    {
        $orderId = session('last_order_id');

        if (! $orderId) {
            return redirect()->route('products.index');
        }

        $order = Order::with('items.product')->findOrFail($orderId);

        return view('checkout.thanks', compact('order'));
    }

    private function cartItems(): array
    {
        $cart = session('cart', []);

        $products = Product::whereIn('id', collect($cart)->pluck('product_id'))
            ->get()
            ->keyBy('id');

        $items = [];
        $total = 0;

        foreach ($cart as $row) {
            $product = $products[$row['product_id']] ?? null;

            if (! $product) {
                continue;
            }

            $total += $product->price * $row['quantity'];

            $items[] = [
                'product' => $product,
                'size' => $row['size'],
                'quantity' => $row['quantity'],
            ];
        }

        return [$items, $total];
    }
}