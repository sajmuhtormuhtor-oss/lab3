@extends('layouts.app')

@section('content')
<main class="container py-4">
    <h1 class="page-title h2 mb-4">Победители Континентального кубка</h1>

    <div class="row g-4 row-cols-1 row-cols-sm-2 row-cols-lg-3">
        @forelse ($winners as $winner)
            @include('cup-winners._card')
        @empty
            <div class="col-12">
                <div class="alert alert-secondary">Объектов пока нет.</div>
            </div>
        @endforelse
    </div>
</main>

@include('cup-winners._modal')
@endsection