@extends('layouts.admin')

@section('title', 'Заказ #' . $order->id)

@section('content')
<h1>Заказ #{{ $order->id }}</h1>

<div class="row">
    <div class="col-md-6">
        <div class="card mb-4">
            <div class="card-header">Информация о покупателе</div>
            <div class="card-body">
                <p><strong>ФИО:</strong> {{ $order->full_name }}</p>
                <p><strong>Email:</strong> {{ $order->email }}</p>
                <p><strong>Телефон:</strong> {{ $order->phone }}</p>
                <p><strong>Адрес доставки:</strong> {{ $order->address }}</p>
                <p><strong>Пожелания:</strong> {{ $order->notes ?: 'Нет' }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card mb-4">
            <div class="card-header">Статус заказа</div>
            <div class="card-body">
                <p><strong>Текущий статус:</strong> 
                    @if($order->status == 'new')
                        <span class="badge bg-warning">Новый</span>
                    @elseif($order->status == 'paid')
                        <span class="badge bg-success">Оплачен</span>
                    @elseif($order->status == 'cancelled')
                        <span class="badge bg-danger">Отменён</span>
                    @endif
                </p>
                <form method="POST" action="{{ route('admin.orders.update-status', $order->id) }}">
                    @csrf
                    <div class="row g-2">
                        <div class="col-auto">
                            <select name="status" class="form-select">
                                <option value="new" {{ $order->status == 'new' ? 'selected' : '' }}>Новый</option>
                                <option value="paid" {{ $order->status == 'paid' ? 'selected' : '' }}>Оплачен</option>
                                <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Отменён</option>
                            </select>
                        </div>
                        <div class="col-auto">
                            <button type="submit" class="btn btn-primary">Изменить статус</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<h3>Состав заказа</h3>
<table class="table table-bordered">
    <thead>
        <tr>
            <th>Товар</th>
            <th>Цена</th>
            <th>Количество</th>
            <th>Сумма</th>
        </tr>
    </thead>
    <tbody>
        @foreach($order->items as $item)
        <tr>
            <td>{{ $item->product->name }}</td>
            <td>{{ number_format($item->price, 2, ',', ' ') }} руб.</td>
            <td>{{ $item->quantity }}</td>
            <td>{{ number_format($item->price * $item->quantity, 2, ',', ' ') }} руб.</td>
        </tr>
        @endforeach
    </tbody>
    <tfoot>
        <tr>
            <th colspan="3">Итого</th>
            <th>{{ number_format($order->items->sum(function($item) { return $item->price * $item->quantity; }), 2, ',', ' ') }} руб.</th>
        </tr>
    </tfoot>
</table>

<a href="{{ route('admin.orders.index') }}" class="btn btn-secondary">Назад к списку</a>
@endsection