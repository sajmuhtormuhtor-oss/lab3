@extends('layouts.app')

@section('title', $winner->winner)

@section('content')
<main class="container py-4">
    @include('cup-winners._details')

    @include('cup-winners._comments')

    <a class="btn btn-accent mt-4" href="{{ route('cup-winners.index') }}">&larr; К списку</a>
</main>
@endsection