{{-- Шаблон для страниц входа и регистрации (Breeze подключает его через <x-guest-layout>).
     Берём общий шаблон сайта и кладём форму в карточку по центру. --}}
@extends('layouts.app')

@section('content')
<main class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-5">
            <div class="card shadow-sm">
                <div class="card-body p-4">
                    {{ $slot }}
                </div>
            </div>
        </div>
    </div>
</main>
@endsection