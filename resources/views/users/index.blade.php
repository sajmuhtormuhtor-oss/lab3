@extends('layouts.app')

@section('title', 'Пользователи')

@section('content')
<main class="container py-4">
    <h1 class="page-title h2 mb-4">Пользователи</h1>

    {{-- Навигация по пользователям: имя ведёт на список его объектов --}}
    <div class="list-group col-lg-8">
        @foreach ($users as $user)
            <div class="list-group-item d-flex flex-wrap gap-2 justify-content-between align-items-center">
                <div>
                    <a href="{{ route('users.show', $user) }}">{{ $user->name }}</a>
                    <span class="text-secondary">{{ '@' . $user->username }}</span>
                    @if (Auth::id() === $user->id)
                        <span class="text-secondary">(это вы)</span>
                    @endif
                    @if ($friendIds->contains($user->id))
                        <span class="badge text-bg-success ms-1"><i class="fa-solid fa-user-group"></i> друг</span>
                    @endif
                </div>

                <div class="d-flex align-items-center gap-2">
                    <span class="badge modal-year rounded-pill" title="Объектов">{{ $user->cup_winners_count }}</span>
                    @include('users._friend-button', ['isFriend' => $friendIds->contains($user->id)])
                </div>
            </div>
        @endforeach
    </div>
</main>
@endsection