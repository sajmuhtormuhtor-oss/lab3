@extends('layouts.app')

@section('title', 'Профиль')

@section('content')
<main class="container py-4">
    <h1 class="page-title h2 mb-4">Профиль</h1>

    <div class="row g-4">
        {{-- Данные пользователя --}}
        <div class="col-lg-4">
            <div class="card h-100">
                <div class="card-body">
                    <h2 class="h5">{{ $user->name }}</h2>
                    <dl class="mb-0">
                        <dt>ID пользователя</dt>
                        <dd>{{ $user->id }}</dd>
                        <dt>Логин</dt>
                        <dd>{{ '@' . $user->username }}</dd>
                        <dt>Email</dt>
                        <dd>{{ $user->email }}</dd>
                        <dt>Роль</dt>
                        <dd class="mb-0">{{ $user->is_admin ? 'Администратор' : 'Пользователь' }}</dd>
                    </dl>
                </div>
            </div>
        </div>

        {{-- Данные для OAuth2-аутентификации --}}
        <div class="col-lg-8">
            <div class="card h-100">
                <div class="card-body">
                    <h2 class="h5"><i class="fa-solid fa-key me-1"></i> Доступ к REST API (OAuth2)</h2>

                    <p class="mb-2">Адрес API: <code>{{ url('/api') }}</code></p>
                    <p>
                        В каждом запросе (например, в Postman) передайте заголовки:<br>
                        <code>Authorization: Bearer &lt;ваш токен&gt;</code><br>
                        <code>Accept: application/json</code>
                    </p>

                    {{-- Новый токен показываем один раз, сразу после создания --}}
                    @if (session('new_token'))
                        <div class="alert alert-warning">
                            <strong>Ваш новый токен.</strong> Скопируйте его сейчас: больше он показан не будет.
                            <textarea class="form-control font-monospace small mt-2" rows="5" readonly
                                      onclick="this.select()">{{ session('new_token') }}</textarea>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('profile.tokens.store') }}" class="row g-2 align-items-start mb-4">
                        @csrf
                        <div class="col-sm-8">
                            <input type="text" name="name" value="{{ old('name', 'Postman') }}" maxlength="50"
                                   class="form-control @error('name') is-invalid @enderror"
                                   placeholder="Название токена">
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-sm-4 d-grid">
                            <button type="submit" class="btn btn-accent">Создать токен</button>
                        </div>
                    </form>

                    <h3 class="h6">Действующие токены</h3>
                    @forelse ($tokens as $token)
                        <div class="d-flex justify-content-between align-items-center border rounded p-2 mb-2">
                            <div>
                                <strong>{{ $token->name }}</strong>
                                <div class="small text-secondary">
                                    создан {{ $token->created_at->format('d.m.Y H:i') }},
                                    действует до {{ $token->expires_at?->format('d.m.Y') }}
                                </div>
                            </div>
                            <form method="POST" action="{{ route('profile.tokens.destroy', $token->id) }}"
                                  onsubmit="return confirm('Отозвать токен? Запросы с ним перестанут работать.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger btn-sm">Отозвать</button>
                            </form>
                        </div>
                    @empty
                        <p class="text-secondary mb-0">Токенов пока нет.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</main>
@endsection