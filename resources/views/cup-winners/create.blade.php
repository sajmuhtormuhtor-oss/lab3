@extends('layouts.app')

@section('title', 'Новый объект')

@section('content')
<main class="container py-4">
    <h1 class="page-title h2 mb-4">Добавление победителя</h1>

    @include('cup-winners._form', [
        'winner' => $winner,
        'action' => route('cup-winners.store'),
    ])
</main>
@endsection