{{-- Карточка одного объекта. Используется в общем списке и на странице пользователя. --}}
<div class="col cards__item">
    <div class="card h-100">
        <div class="card__image position-relative">
            <img src="{{ $winner->logo_url }}" class="card-img-top img-fluid"
                 alt="Логотип {{ $winner->winner }}">
            <span class="badge card__type position-absolute top-0 start-0 m-2">{{ $winner->year }}</span>
        </div>

        <div class="card-body d-flex flex-column">
            <h2 class="card-title h5">{{ $winner->winner }}</h2>
            <p class="card-text">
                Место проведения: {{ $winner->venue }}, {{ $winner->country }}.
                Страна победителя: {{ $winner->winner_country }}.
            </p>

            {{-- Кто добавил объект: ссылка на список объектов этого пользователя --}}
            @if ($winner->user)
                <p class="card-text small">
                    Добавил:
                    <a class="card__author" href="{{ route('users.show', $winner->user) }}">{{ $winner->user->name }}</a>
                </p>
            @endif

            <div class="mt-auto d-grid gap-2">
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
            </div>
        </div>
    </div>
</div>