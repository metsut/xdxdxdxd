@extends('layouts.app')

@section('title', $product->name)

@section('content')
<div class="container">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Главная</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ $product->name }}</li>
        </ol>
    </nav>

    <div class="row">
        <div class="col-md-6">
            @if($product->image)
                <img src="{{ asset('storage/' . $product->image) }}" class="img-fluid rounded" alt="{{ $product->name }}">
            @else
                <div class="bg-light text-center p-5 rounded">Нет изображения</div>
            @endif
        </div>
        <div class="col-md-6">
            <h1>{{ $product->name }}</h1>
            <p class="lead">{{ $product->description }}</p>
            <div class="alert alert-info">
                После оплаты покупка фиксируется в личном кабинете. Выдача цифрового товара происходит вручную администратором.
            </div>
            
            @if($product->discount_percent > 0)
                <p>
                    <span class="text-muted text-decoration-line-through h4">{{ number_format($product->price, 2, ',', ' ') }} руб.</span>
                    <span class="text-danger h2">{{ number_format($product->final_price, 2, ',', ' ') }} руб.</span>
                    <span class="badge bg-danger fs-6">-{{ $product->discount_percent }}%</span>
                </p>
            @else
                <h3 class="text-primary">{{ number_format($product->price, 2, ',', ' ') }} руб.</h3>
            @endif
            
            @if($product->stock > 0)
                <p class="text-success mb-2">Доступно для покупки</p>
                @auth
                    <a href="{{ route('checkout', $product->id) }}" class="btn btn-success btn-lg mt-3">Купить</a>
                @else
                    <div class="alert alert-info mt-3">
                        Чтобы купить товар, пожалуйста, <a href="{{ route('login') }}">войдите</a> или <a href="{{ route('register') }}">зарегистрируйтесь</a>.
                    </div>
                @endauth
            @else
                <p class="text-danger">Временно недоступно</p>
                <button class="btn btn-secondary btn-lg mt-3" disabled>Недоступно</button>
            @endif
        </div>
    </div>
</div>
@endsection