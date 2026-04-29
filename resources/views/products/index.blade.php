@extends('layouts.app')

@section('title', 'Каталог товаров')

@section('content')
<div class="container">
    <h1 class="mb-4">Каталог цифровых товаров</h1>
    <p class="text-muted mb-4">Программы, материалы и цифровой контент для компьютеров и смартфонов.</p>

    <div class="row">
        @forelse($products as $product)
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                @if($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}" class="card-img-top" alt="{{ $product->name }}">
                @else
                    <div class="card-img-top bg-light text-center py-5">Нет фото</div>
                @endif
                <div class="card-body">
                    <h5 class="card-title">{{ $product->name }}</h5>
                    <p class="card-text">{{ Str::limit($product->description, 100) }}</p>
                    @if($product->discount_percent > 0)
                        <p class="card-text">
                            <span class="text-muted text-decoration-line-through">{{ number_format($product->price, 2, ',', ' ') }} руб.</span>
                            <span class="text-danger fw-bold">{{ number_format($product->final_price, 2, ',', ' ') }} руб.</span>
                            <span class="badge bg-danger">-{{ $product->discount_percent }}%</span>
                        </p>
                    @else
                        <p class="card-text"><strong>{{ number_format($product->price, 2, ',', ' ') }} руб.</strong></p>
                    @endif
                    <a href="{{ route('product.show', $product->id) }}" class="btn btn-primary">Открыть</a>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <p>Цифровых товаров пока нет.</p>
        </div>
        @endforelse
    </div>

    <div class="mt-4">
        {{ $products->links() }}
    </div>
</div>
@endsection