@extends('layouts.app')

@section('content')
<main class="container py-4">
    <h1 class="page-title h2 mb-4">Победители Континентального кубка</h1>

    <div class="row g-4 row-cols-1 row-cols-sm-2 row-cols-md-2 row-cols-lg-3 row-cols-xl-3 row-cols-xxl-4 row-cols-xxxl-5">
        @forelse ($winners as $winner)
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

                        <div class="mt-auto d-grid gap-2">
                            <a class="btn btn-accent card__more"
                               href="{{ route('cup-winners.show', $winner) }}">Подробнее</a>

                            {{-- Кнопка появится сама, когда добавим маршрут edit (этап 5) --}}
                            @if (Route::has('cup-winners.edit'))
                                <a class="btn btn-light btn-sm"
                                   href="{{ route('cup-winners.edit', $winner) }}">Редактировать</a>
                            @endif

                            <form method="POST" action="{{ route('cup-winners.destroy', $winner) }}"
                                  class="d-grid" onsubmit="return confirm('Удалить этот объект?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Удалить</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-secondary">Объектов пока нет.</div>
            </div>
        @endforelse
    </div>
</main>

{{-- Модальное окно: содержимое подгружается из действия show --}}
<div class="modal fade" id="detailsModal" tabindex="-1" aria-labelledby="detailsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="detailsModalLabel">Подробнее</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
            </div>
            <div class="modal-body" id="modalBody"></div>
            <div class="modal-footer">
                <span class="me-auto text-secondary" id="modalCounter"></span>
                <button type="button" class="btn btn-outline-secondary" id="modalPrev">&larr;</button>
                <button type="button" class="btn btn-outline-secondary" id="modalNext">&rarr;</button>
                <button type="button" class="btn btn-accent" data-bs-dismiss="modal">Закрыть</button>
            </div>
        </div>
    </div>
</div>
@endsection