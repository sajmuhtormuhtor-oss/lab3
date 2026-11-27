<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Континентальный кубок IIHF')</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>

<nav class="navbar navbar-expand-md app-navbar" data-bs-theme="dark">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="{{ route('cup-winners.index') }}">
            <span class="app-logo">K</span>
            <span class="ms-3">Континентальный кубок</span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navMenu" aria-controls="navMenu"
                aria-expanded="false" aria-label="Меню">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link active" href="{{ route('cup-winners.index') }}">Победители</a>
                </li>
                <li class="nav-item"><a class="nav-link" href="#footer">Контакты</a></li>
            </ul>

            {{-- Кнопка появится сама, когда мы добавим маршрут create (этап 5) --}}
            @if (Route::has('cup-winners.create'))
                <a class="btn btn-accent mt-2 mt-md-0" href="{{ route('cup-winners.create') }}">Добавить</a>
            @endif
        </div>
    </div>
</nav>

@if (session('status'))
    <div class="container pt-3">
        <div class="alert alert-success alert-dismissible fade show mb-0" role="alert">
            {{ session('status') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Закрыть"></button>
        </div>
    </div>
@endif

@yield('content')

<footer class="app-footer mt-5 py-4" id="footer">
    <div class="container d-flex justify-content-between align-items-center">
        <span>Сайфидинов Мустафо</span>
        <div class="footer__social d-flex gap-2">
            <a href="#" aria-label="LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>
            <a href="#" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
            <a href="#" aria-label="X"><i class="fa-brands fa-x-twitter"></i></a>
        </div>
    </div>
</footer>

<script src="{{ asset('js/app.js') }}"></script>
</body>
</html>