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
                    <a class="nav-link @if (request()->routeIs('cup-winners.*')) active @endif"
                       href="{{ route('cup-winners.index') }}">Победители</a>
                </li>
                @auth
                    <li class="nav-item">
                        <a class="nav-link @if (request()->routeIs('feed')) active @endif"
                           href="{{ route('feed') }}">Лента</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link @if (request()->routeIs('users.*')) active @endif"
                           href="{{ route('users.index') }}">Пользователи</a>
                    </li>
                    {{-- Только администратор: удалённые объекты и их число --}}
                    @can('restore-cup-winner')
                        <li class="nav-item">
                            <a class="nav-link @if (request()->routeIs('trash.*')) active @endif"
                               href="{{ route('trash.index') }}">
                                Удалённые
                                <span class="badge text-bg-danger">{{ \App\Models\CupWinner::onlyTrashed()->count() }}</span>
                            </a>
                        </li>
                    @endcan
                @endauth
                <li class="nav-item"><a class="nav-link" href="#footer">Контакты</a></li>
            </ul>

            <div class="d-flex flex-wrap align-items-center gap-2 mt-2 mt-md-0">
                @auth
                    @can('create-cup-winner')
                        <a class="btn btn-accent" href="{{ route('cup-winners.create') }}">Добавить</a>
                    @endcan

                    {{-- Меню пользователя: профиль и кнопка выхода --}}
                    <div class="dropdown">
                        <button class="btn btn-outline-light dropdown-toggle" type="button"
                                data-bs-toggle="dropdown" aria-expanded="false">
                            {{ Auth::user()->name }}
                            @if (Auth::user()->is_admin)
                                <span class="badge text-bg-warning ms-1">админ</span>
                            @endif
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="{{ route('profile.show') }}">Профиль и API-токены</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                {{-- Выход только через POST-запрос с CSRF-токеном --}}
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item">Выйти</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                @else
                    <a class="btn btn-outline-light" href="{{ route('login') }}">Вход</a>
                    <a class="btn btn-accent" href="{{ route('register') }}">Регистрация</a>
                @endauth
            </div>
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

{{-- Сообщение об ошибке (например, «нельзя восстановить») --}}
@if (session('error'))
    <div class="container pt-3">
        <div class="alert alert-danger alert-dismissible fade show mb-0" role="alert">
            {{ session('error') }}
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