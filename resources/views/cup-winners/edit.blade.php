@extends('layouts.app')

@section('title', 'Редактирование')

@section('content')
<main class="container py-4">
    <h1 class="page-title h2 mb-4">Редактирование: {{ $winner->winner }}</h1>

    @include('cup-winners._form', [
        'winner' => $winner,
        'action' => route('cup-winners.update', $winner),
    ])
</main>
@endsection