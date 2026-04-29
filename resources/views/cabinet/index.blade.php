@extends('layouts.app')

@section('title', 'Личный кабинет')

@section('content')
<div class="container">
    <h1>Личный кабинет</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <h3 class="mt-4">История заказов</h3>

    @if($orders->isEmpty())
        <p>У вас пока нет заказов.</p>
    @else
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>№ заказа</th>
                        <th>Дата</th>
                        <th>Товары</th>
                        <th>Сумма</th>
                        <th>Статус</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $order)
                    <tr>
                        <td>{{ $order->id }}</td>
                        <td>{{ $order->created_at->format('d.m.Y H:i') }}</td>
                        <td>
                            @foreach($order->items as $item)
                                {{ $item->product->name }} ({{ $item->quantity }} шт.)<br>
                            @endforeach
                        </td>
                        <td>{{ number_format($order->items->sum(function($item) { 
                            return $item->price * $item->quantity; 
                        }), 2, ',', ' ') }} руб.</td>
                        <td>
                            @if($order->status == 'new')
                                <span class="badge bg-warning">Новый</span>
                            @elseif($order->status == 'paid')
                                <span class="badge bg-success">Оплачен</span>
                            @elseif($order->status == 'cancelled')
                                <span class="badge bg-danger">Отменён</span>
                            @endif
                        </td>
                        <td>
                            @if($order->status == 'new')
                                <a href="{{ route('payment.show', $order->id) }}" class="btn btn-sm btn-primary">Оплатить</a>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection