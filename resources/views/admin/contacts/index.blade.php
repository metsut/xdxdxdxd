@extends('layouts.admin')

@section('title', 'Сообщения обратной связи')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Сообщения обратной связи</h1>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered">
    <thead>
        <tr>
            <th>ID</th>
            <th>Имя</th>
            <th>Email</th>
            <th>Сообщение</th>
            <th>Дата</th>
            <th>Действия</th>
        </tr>
    </thead>
    <tbody>
        @forelse($messages as $message)
        <tr>
            <td>{{ $message->id }}</td>
            <td>{{ $message->name }}</td>
            <td>{{ $message->email }}</td>
            <td>{{ Str::limit($message->message, 50) }}</td>
            <td>{{ $message->created_at->format('d.m.Y H:i') }}</td>
            <td>
                <a href="{{ route('admin.contacts.show', $message->id) }}" class="btn btn-sm btn-info">Просмотр</a>
                <form action="{{ route('admin.contacts.destroy', $message->id) }}" method="POST" style="display: inline-block;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Удалить сообщение?')">Удалить</button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="6" class="text-center">Сообщений пока нет.</td>
        </tr>
        @endforelse
    </tbody>
</table>

{{ $messages->links() }}
@endsection