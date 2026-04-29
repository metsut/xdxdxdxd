@extends('layouts.admin')

@section('title', 'Сообщение #' . $contact->id)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Сообщение #{{ $contact->id }}</h1>
    <a href="{{ route('admin.contacts.index') }}" class="btn btn-secondary">Назад к списку</a>
</div>

<div class="card">
    <div class="card-header">
        Информация о отправителе
    </div>
    <div class="card-body">
        <p><strong>Имя:</strong> {{ $contact->name }}</p>
        <p><strong>Email:</strong> {{ $contact->email }}</p>
        <p><strong>Дата:</strong> {{ $contact->created_at->format('d.m.Y H:i') }}</p>
    </div>
</div>

<div class="card mt-4">
    <div class="card-header">
        Сообщение
    </div>
    <div class="card-body">
        <p>{{ nl2br(e($contact->message)) }}</p>
    </div>
</div>

<form action="{{ route('admin.contacts.destroy', $contact->id) }}" method="POST" class="mt-3">
    @csrf
    @method('DELETE')
    <button type="submit" class="btn btn-danger" onclick="return confirm('Удалить сообщение?')">Удалить сообщение</button>
</form>
@endsection