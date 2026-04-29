@extends('layouts.admin')

@section('title', 'Редактировать товар')

@section('content')
<h1>Редактировать товар: {{ $product->name }}</h1>

<form method="POST" action="{{ route('admin.products.update', $product->id) }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label for="name" class="form-label">Название</label>
        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $product->name) }}" required>
        @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="description" class="form-label">Описание</label>
        <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="5" required>{{ old('description', $product->description) }}</textarea>
        @error('description')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="mb-3">
                <label for="price" class="form-label">Цена (руб.)</label>
                <input type="number" step="0.01" class="form-control @error('price') is-invalid @enderror" id="price" name="price" value="{{ old('price', $product->price) }}" required>
                @error('price')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>
        <div class="col-md-6">
            <div class="mb-3">
                <label for="discount_percent" class="form-label">Скидка (%)</label>
                <input type="number" min="0" max="100" class="form-control @error('discount_percent') is-invalid @enderror" id="discount_percent" name="discount_percent" value="{{ old('discount_percent', $product->discount_percent) }}">
                <small class="form-text text-muted">0 = без скидки</small>
                @error('discount_percent')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>
    </div>

    {{-- Динамический расчёт цены со скидкой --}}
    <div class="mb-3 p-3 border rounded" style="background-color: #f8f9fa; color: #000;" id="pricePreview">
        <strong>Цена со скидкой:</strong> <span id="finalPrice">{{ number_format($product->final_price, 2, ',', ' ') }}</span> руб.
    </div>

    <div class="mb-3">
        <label for="stock" class="form-label">Количество на складе</label>
        <input type="number" min="0" class="form-control @error('stock') is-invalid @enderror" id="stock" name="stock" value="{{ old('stock', $product->stock) }}" required>
        @error('stock')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="image" class="form-label">Изображение</label>
        @if($product->image)
            <div class="mb-2">
                <img src="{{ asset('storage/' . $product->image) }}" style="max-height: 100px;" alt="">
            </div>
        @endif
        <input type="file" class="form-control @error('image') is-invalid @enderror" id="image" name="image" accept="image/*">
        <small class="form-text text-muted">Оставьте пустым, чтобы не менять изображение.</small>
        @error('image')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <button type="submit" class="btn btn-primary">Обновить</button>
    <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Отмена</a>
</form>

{{-- Скрипт для расчёта цены со скидкой в реальном времени --}}
<script>
    (function() {
        const priceInput = document.getElementById('price');
        const discountInput = document.getElementById('discount_percent');
        const finalSpan = document.getElementById('finalPrice');

        function updateFinalPrice() {
            let price = parseFloat(priceInput.value) || 0;
            let discount = parseFloat(discountInput.value) || 0;
            if (discount < 0) discount = 0;
            if (discount > 100) discount = 100;
            let final = price * (1 - discount / 100);
            finalSpan.textContent = final.toFixed(2).replace('.', ',');
        }

        priceInput.addEventListener('input', updateFinalPrice);
        discountInput.addEventListener('input', updateFinalPrice);
    })();
</script>

{{-- Стили для тёмной темы --}}
<style>
    body.dark-mode #pricePreview {
        background-color: #000000 !important;
        color: #e0e0e0 !important;
        border-color: #265b25 !important;
    }
    body.dark-mode #pricePreview strong {
        color: #00df29 !important;
    }
</style>
@endsection