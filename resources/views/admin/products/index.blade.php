@extends('layouts.admin')

@section('title', 'Управление товарами')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Товары</h1>
    <a href="{{ route('admin.products.create') }}" class="btn btn-success">Добавить товар</a>
</div>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>ID</th>
            <th>Изображение</th>
            <th>Название</th>
            <th>Цена</th>
            <th>Скидка</th>
            <th>Цена со скидкой</th>
            <th>Остаток</th>
            <th>Дата создания</th>
            <th>Действия</th>
        </tr>
    </thead>
    <tbody>
        @foreach($products as $product)
        <tr>
            <td>{{ $product->id }}</td>
            <td>
                @if($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}" style="max-height: 50px;" alt="">
                @else
                    Нет фото
                @endif
            </td>
            <td>{{ $product->name }}</td>
            <td>{{ number_format($product->price, 2, ',', ' ') }} руб.</td>
            <td>
                @if($product->discount_percent > 0)
                    {{ $product->discount_percent }}%
                @else
                    -
                @endif
            </td>
            <td>{{ number_format($product->final_price, 2, ',', ' ') }} руб.</td>
            <td>{{ $product->stock }}</td>
            <td>{{ $product->created_at->format('d.m.Y') }}</td>
            <td>
                <a href="{{ route('admin.products.edit', $product->id) }}" class="btn btn-sm btn-primary">Редактировать</a>
                <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" style="display: inline-block;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Удалить товар?')">Удалить</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

{{-- Пагинация --}}
<div class="mt-4">
    {{ $products->links() }}
</div>
@endsection