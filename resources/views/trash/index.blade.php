@extends('layouts.app')

@section('title', 'Удалённые объекты')

@section('content')
<main class="container py-4">
    <h1 class="page-title h2 mb-1">Удалённые объекты</h1>
    <p class="text-secondary mb-4">Что удалили пользователи. Сначала недавно удалённые.</p>

    @if ($winners->isEmpty())
        <div class="alert alert-secondary">Удалённых объектов нет.</div>
    @else
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Год</th>
                        <th>Победитель</th>
                        <th>Владелец</th>
                        <th>Кто удалил</th>
                        <th>Когда</th>
                        <th class="text-end">Действия</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($winners as $winner)
                        <tr>
                            <td>{{ $winner->year }}</td>
                            <td>{{ $winner->winner }}</td>
                            <td>
                                @if ($winner->user)
                                    <a href="{{ route('users.show', $winner->user) }}">{{ $winner->user->name }}</a>
                                @else
                                    <span class="text-secondary">—</span>
                                @endif
                            </td>
                            <td>
                                @if ($winner->deletedBy)
                                    {{ $winner->deletedBy->name }}
                                    {{-- Видно сразу, удалил обычный пользователь или администратор --}}
                                    @if ($winner->deletedBy->is_admin)
                                        <span class="badge text-bg-warning">админ</span>
                                    @else
                                        <span class="badge text-bg-secondary">не админ</span>
                                    @endif
                                @else
                                    <span class="text-secondary">неизвестно</span>
                                @endif
                            </td>
                            <td>{{ $winner->deleted_at->format('d.m.Y H:i') }}</td>
                            <td class="text-end text-nowrap">
                                <form method="POST" action="{{ route('cup-winners.restore', $winner) }}" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-success btn-sm">Восстановить</button>
                                </form>
                                <form method="POST" action="{{ route('cup-winners.force-destroy', $winner) }}" class="d-inline"
                                      onsubmit="return confirm('Удалить навсегда? Вернуть будет нельзя.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm">Удалить навсегда</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</main>
@endsection