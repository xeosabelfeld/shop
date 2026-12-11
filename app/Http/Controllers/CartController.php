<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = session('cart', []);

        $products = Product::whereIn('id', collect($cart)->pluck('product_id'))
            ->get()
            ->keyBy('id');

        $items = [];
        $total = 0;

        foreach ($cart as $key => $row) {
            $product = $products[$row['product_id']] ?? null;

            if (! $product) {
                continue;
            }

            $sum = $product->price * $row['quantity'];
            $total += $sum;

            $items[] = [
                'key' => $key,
                'product' => $product,
                'size' => $row['size'],
                'quantity' => $row['quantity'],
                'sum' => $sum,
            ];
        }

        return view('cart.index', compact('items', 'total'));
    }

    public function add(Request $request, Product $product)
    {
        $data = $request->validate([
            'size' => ['required', 'in:S,M,L,XL'],
        ]);

        $cart = session('cart', []);
        $key = $product->id . '-' . $data['size'];

        if (isset($cart[$key])) {
            $cart[$key]['quantity']++;
        } else {
            $cart[$key] = [
                'product_id' => $product->id,
                'size' => $data['size'],
                'quantity' => 1,
            ];
        }

        session(['cart' => $cart]);

        return redirect()->route('cart.index');
    }

    public function update(Request $request, string $key)
    {
        $data = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:10'],
        ]);

        $cart = session('cart', []);

        if (isset($cart[$key])) {
            $cart[$key]['quantity'] = $data['quantity'];
            session(['cart' => $cart]);
        }

        return back();
    }

    public function remove(string $key)
    {
        $cart = session('cart', []);
        unset($cart[$key]);
        session(['cart' => $cart]);

        return back();
    }
}