{{-- Карточка одного объекта. Используется в общем списке, на странице пользователя и в ленте. --}}
<div class="col cards__item">
    <div class="card h-100">
        <div class="card__image position-relative">
            {{-- Удалённый объект показываем бледным --}}
            <img src="{{ $winner->logo_url }}" class="card-img-top img-fluid @if ($winner->trashed()) opacity-25 @endif"
                 alt="Логотип {{ $winner->winner }}">
            <span class="badge card__type position-absolute top-0 start-0 m-2">{{ $winner->year }}</span>
            @if ($winner->trashed())
                <span class="badge text-bg-danger position-absolute top-0 end-0 m-2">Удалён</span>
            @endif
        </div>

        <div class="card-body d-flex flex-column">
            <h2 class="card-title h5">{{ $winner->winner }}</h2>
            <p class="card-text">
                Место проведения: {{ $winner->venue }}, {{ $winner->country }}.
                Страна победителя: {{ $winner->winner_country }}.
            </p>

            {{-- Кто добавил объект и сколько у него комментариев --}}
            <p class="card-text small d-flex justify-content-between">
                @if ($winner->user)
                    <span>
                        Добавил:
                        <a class="card__author" href="{{ route('users.show', $winner->user) }}">{{ $winner->user->name }}</a>
                    </span>
                @endif
                <span title="Комментарии">
                    <i class="fa-solid fa-comment"></i> {{ $winner->comments_count ?? 0 }}
                </span>
            </p>

            {{-- Дата добавления (выводится в ленте) --}}
            @isset($showDate)
                <p class="card-text small">
                    <i class="fa-solid fa-clock me-1"></i>
                    Добавлено {{ $winner->created_at->format('d.m.Y H:i') }}
                </p>
            @endisset

            <div class="mt-auto d-grid gap-2">
                @if ($winner->trashed())
                    {{-- Удалённый объект: только восстановить или удалить навсегда (администратор) --}}
                    @can('restore-cup-winner', $winner)
                        <form method="POST" action="{{ route('cup-winners.restore', $winner) }}" class="d-grid">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-success btn-sm">Восстановить</button>
                        </form>
                    @endcan

                    @can('force-delete-cup-winner', $winner)
                        <form method="POST" action="{{ route('cup-winners.force-destroy', $winner) }}"
                              class="d-grid" onsubmit="return confirm('Удалить навсегда? Вернуть будет нельзя.')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger btn-sm">Удалить навсегда</button>
                        </form>
                    @endcan
                @else
                    <a class="btn btn-accent card__more"
                       href="{{ route('cup-winners.show', $winner) }}">Подробнее</a>

                    {{-- Кнопки видны только тем, кому Gate разрешает действие --}}
                    @can('update-cup-winner', $winner)
                        <a class="btn btn-light btn-sm"
                           href="{{ route('cup-winners.edit', $winner) }}">Редактировать</a>
                    @endcan

                    @can('delete-cup-winner', $winner)
                        <form method="POST" action="{{ route('cup-winners.destroy', $winner) }}"
                              class="d-grid" onsubmit="return confirm('Удалить этот объект?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Удалить</button>
                        </form>
                    @endcan
                @endif
            </div>
        </div>
    </div>
</div>