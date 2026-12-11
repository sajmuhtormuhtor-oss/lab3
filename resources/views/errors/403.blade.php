@extends('layouts.app')

@section('title', 'Доступ запрещён')

@section('content')
<main class="container py-5 text-center">
    <h1 class="page-title display-4">403</h1>
    <p class="lead">У вас нет прав на это действие.</p>
    <a class="btn btn-accent" href="{{ route('cup-winners.index') }}">&larr; К списку</a>
</main>
@endsection