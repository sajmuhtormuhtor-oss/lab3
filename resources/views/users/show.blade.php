@extends('layouts.app')

@section('title', $user->name)

@section('content')
<main class="container py-4">
    <a href="{{ route('users.index') }}">&larr; Все пользователи</a>

    <div class="d-flex flex-wrap align-items-center gap-3 my-3">
        <h1 class="page-title h2 mb-0">Объекты пользователя {{ $user->name }}</h1>
        @include('users._friend-button', ['isFriend' => Auth::user()->isFriendWith($user)])
    </div>

    {{-- Список друзей этого пользователя --}}
    <p>
        <i class="fa-solid fa-user-group me-1"></i>
        Друзья:
        @forelse ($friends as $friend)
            <a href="{{ route('users.show', $friend) }}">{{ $friend->name }}</a>@if (! $loop->last), @endif
        @empty
            <span class="text-secondary">пока нет</span>
        @endforelse
    </p>

    @if ($showTrashed)
        <p class="text-secondary">В списке показаны и удалённые объекты (отмечены красной меткой).</p>
    @endif

    <div class="row g-4 row-cols-1 row-cols-sm-2 row-cols-lg-3">
        @forelse ($winners as $winner)
            @include('cup-winners._card')
        @empty
            <div class="col-12">
                <div class="alert alert-secondary">У этого пользователя пока нет объектов.</div>
            </div>
        @endforelse
    </div>
</main>

@include('cup-winners._modal')
@endsection