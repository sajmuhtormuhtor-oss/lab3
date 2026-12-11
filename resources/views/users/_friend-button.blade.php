{{-- Кнопка «Добавить в друзья» / «Удалить из друзей». Самому себе не показываем. --}}
@if (Auth::id() !== $user->id)
    @if ($isFriend)
        <form method="POST" action="{{ route('friends.destroy', $user) }}" class="d-inline">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-outline-secondary btn-sm">
                <i class="fa-solid fa-user-minus me-1"></i> Удалить из друзей
            </button>
        </form>
    @else
        <form method="POST" action="{{ route('friends.store', $user) }}" class="d-inline">
            @csrf
            <button type="submit" class="btn btn-accent btn-sm">
                <i class="fa-solid fa-user-plus me-1"></i> Добавить в друзья
            </button>
        </form>
    @endif
@endif