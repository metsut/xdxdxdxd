@extends('layouts.admin')

@section('title', 'Управление заказами')

@section('content')
<h1>Заказы</h1>

<form method="GET" action="{{ route('admin.orders.index') }}" class="mb-4">
    <div class="row g-3">
        <div class="col-auto">
            <select name="status" class="form-select">
                <option value="">Все статусы</option>
                <option value="new" {{ request('status') == 'new' ? 'selected' : '' }}>Новые</option>
                <option value="paid" {{ request('status') == 'paid' ? 'selected' : '' }}>Оплаченные</option>
                <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Отменённые</option>
            </select>
        </div>
        <div class="col-auto">
            <button type="submit" class="btn btn-primary">Фильтровать</button>
        </div>
    </div>
</form>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>№ заказа</th>
            <th>Покупатель</th>
            <th>Email</th>
            <th>Телефон</th>
            <th>Сумма</th>
            <th>Статус</th>
            <th>Дата</th>
            <th>Действия</th>
        </tr>
    </thead>
    <tbody>
        @foreach($orders as $order)
        <tr>
            <td>{{ $order->id }}</td>
            <td>{{ $order->full_name }}</td>
            <td>{{ $order->email }}</td>
            <td>{{ $order->phone }}</td>
            <td>{{ number_format($order->items->sum(function($item) { return $item->price * $item->quantity; }), 2, ',', ' ') }} руб.</td>
            <td>
                @if($order->status == 'new')
                    <span class="badge bg-warning">Новый</span>
                @elseif($order->status == 'paid')
                    <span class="badge bg-success">Оплачен</span>
                @elseif($order->status == 'cancelled')
                    <span class="badge bg-danger">Отменён</span>
                @endif
            </td>
            <td>{{ $order->created_at->format('d.m.Y H:i') }}</td>
            <td>
                <a href="{{ route('admin.orders.show', $order->id) }}" class="btn btn-sm btn-info">Просмотр</a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

{{-- Пагинация --}}
<div class="mt-4">
    {{ $orders->links() }}
</div>
@endsection