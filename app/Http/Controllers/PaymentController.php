<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class PaymentController extends Controller
{

    public function show(Order $order)
    {
      
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        return view('payment.show', compact('order'));
    }


    public function success(Order $order)
{
    if ($order->user_id !== auth()->id()) {
        abort(403);
    }


    foreach ($order->items as $item) {
        $product = $item->product;
        $product->decrement('stock', $item->quantity);
    }

    $order->update(['status' => 'paid']);

    return redirect()->route('cabinet')->with('success', 'Оплата прошла успешно!');
}

public function fail(Order $order)
{
    if ($order->user_id !== auth()->id()) {
        abort(403);
    }

    $order->update(['status' => 'cancelled']);

    return redirect()->route('cabinet')->with('error', 'Оплата не прошла. Попробуйте ещё раз.');
}
}