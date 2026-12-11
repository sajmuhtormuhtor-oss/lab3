@extends('layouts.app')

@section('title', 'Лента')

@section('content')
<main class="container py-4">
    <h1 class="page-title h2 mb-1">Лента</h1>
    <p class="text-secondary mb-4">Объекты, которые добавили ваши друзья. Сначала самые новые.</p>

    @if (! $hasFriends)
        <div class="alert alert-secondary">
            У вас пока нет друзей. Найдите их в списке
            <a href="{{ route('users.index') }}">пользователей</a>.
        </div>
    @else
        <div class="row g-4 row-cols-1 row-cols-sm-2 row-cols-lg-3">
            @forelse ($winners as $winner)
                {{-- showDate: в ленте показываем, когда объект добавлен --}}
                @include('cup-winners._card', ['showDate' => true])
            @empty
                <div class="col-12">
                    <div class="alert alert-secondary">Ваши друзья пока ничего не добавили.</div>
                </div>
            @endforelse
        </div>
    @endif
</main>

@include('cup-winners._modal')
@endsection