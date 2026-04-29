<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{

    public function create(Product $product)
    {
        if ($product->stock < 1) {
            return redirect()->route('product.show', $product->id)->with('error', 'Товар закончился.');
        }
        return view('orders.create', compact('product'));
    }


    public function store(Request $request)
{
    $validated = $request->validate([
        'product_id' => 'required|exists:products,id',
        'address' => 'required|string|max:255',
        'email' => 'required|email|max:255',
        'phone' => 'required|string|max:20',
        'full_name' => 'required|string|max:255',
        'notes' => 'nullable|string',
    ]);

    $product = Product::findOrFail($validated['product_id']);

    if ($product->stock < 1) {
        return back()->withErrors(['product' => 'Товар закончился.']);
    }

    $order = Order::create([
        'user_id' => Auth::id(),
        'status' => 'new',
        'address' => $validated['address'],
        'email' => $validated['email'],
        'phone' => $validated['phone'],
        'full_name' => $validated['full_name'],
        'notes' => $validated['notes'],
    ]);

    $order->items()->create([
        'product_id' => $product->id,
        'quantity' => 1,
        'price' => $product->final_price,
    ]);

    return redirect()->route('payment.show', $order->id);
}
}