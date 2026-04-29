@extends('layouts.app')

@section('title', 'Оплата заказа')

@section('content')
<div class="container">
    <h1>Оплата заказа #{{ $order->id }}</h1>

    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">Детали заказа</div>
                <div class="card-body">
                    <p><strong>Сумма к оплате:</strong> 
                        {{ number_format($order->items->sum(function($item) { 
                            return $item->price * $item->quantity; 
                        }), 2, ',', ' ') }} руб.
                    </p>
                    <p><strong>Статус:</strong> 
                        @if($order->status == 'new')
                            <span class="badge bg-warning">Новый</span>
                        @elseif($order->status == 'paid')
                            <span class="badge bg-success">Оплачен</span>
                        @elseif($order->status == 'cancelled')
                            <span class="badge bg-danger">Отменён</span>
                        @endif
                    </p>
                </div>
            </div>

            <div class="card mt-3">
                <div class="card-header">Имитация оплаты</div>
                <div class="card-body">
                    <p>В реальном проекте здесь будет интеграция с банковской системой.</p>
                    <form method="POST" action="{{ route('payment.success', $order->id) }}" style="display: inline-block;">
                        @csrf
                        <button type="submit" class="btn btn-success">Оплата прошла</button>
                    </form>
                    <form method="POST" action="{{ route('payment.fail', $order->id) }}" style="display: inline-block;">
                        @csrf
                        <button type="submit" class="btn btn-danger">Оплата не прошла</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection