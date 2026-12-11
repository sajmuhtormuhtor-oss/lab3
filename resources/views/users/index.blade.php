@extends('layouts.app')

@section('title', 'Пользователи')

@section('content')
<main class="container py-4">
    <h1 class="page-title h2 mb-4">Пользователи</h1>

    {{-- Навигация по пользователям: каждая строка ведёт на список его объектов --}}
    <div class="list-group col-lg-6">
        @foreach ($users as $user)
            <a href="{{ route('users.show', $user) }}"
               class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                <span>
                    {{ $user->name }}
                    <span class="text-secondary">{{ '@' . $user->username }}</span>
                    @if (Auth::id() === $user->id)
                        <span class="text-secondary">(это вы)</span>
                    @endif
                </span>
                <span class="badge modal-year rounded-pill">{{ $user->cup_winners_count }}</span>
            </a>
        @endforeach
    </div>
</main>
@endsection