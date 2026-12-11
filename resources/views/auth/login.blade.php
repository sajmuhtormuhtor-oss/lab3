@section('title', 'Вход')

<x-guest-layout>
    <h1 class="page-title h3 mb-4">Вход</h1>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}"
                   class="form-control @error('email') is-invalid @enderror"
                   required autofocus autocomplete="username">
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">Пароль</label>
            <input type="password" id="password" name="password"
                   class="form-control @error('password') is-invalid @enderror"
                   required autocomplete="current-password">
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-check mb-4">
            <input type="checkbox" id="remember_me" name="remember" class="form-check-input">
            <label for="remember_me" class="form-check-label">Запомнить меня</label>
        </div>

        <div class="d-flex justify-content-between align-items-center">
            <a href="{{ route('register') }}">Нет аккаунта? Регистрация</a>
            <button type="submit" class="btn btn-accent">Войти</button>
        </div>
    </form>
</x-guest-layout>