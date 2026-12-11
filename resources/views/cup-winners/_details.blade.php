<div class="row g-3 align-items-start">
    <div class="col-12 col-md-4 text-center">
        @if ($winner->logo_url)
            <img src="{{ $winner->logo_url }}" class="img-fluid modal-logo"
                 alt="Логотип {{ $winner->winner }}">
        @endif
    </div>

    <div class="col-12 col-md-8">
        <h2 class="h4 d-flex align-items-center">
            <span class="badge modal-year me-2">{{ $winner->year }}</span>
            <span>{{ $winner->winner }}</span>
        </h2>

        <dl class="row mb-3">
            <dt class="col-sm-5">Дата начала финала</dt>
            <dd class="col-sm-7">{{ $winner->final_date?->format('d.m.Y') }}</dd>

            <dt class="col-sm-5">Место проведения</dt>
            <dd class="col-sm-7">{{ $winner->venue }}</dd>

            <dt class="col-sm-5">Страна проведения</dt>
            <dd class="col-sm-7">{{ $winner->country }}</dd>

            <dt class="col-sm-5">Страна победителя</dt>
            <dd class="col-sm-7">{{ $winner->winner_country }}</dd>
        </dl>

        <p class="mb-0">{{ $winner->description }}</p>

        {{-- В модальном окне комментарии не выводим, только ссылку на страницу с ними --}}
        @if (request()->ajax())
            <a class="d-inline-block mt-3" href="{{ route('cup-winners.show', $winner) }}#comments">
                <i class="fa-solid fa-comments me-1"></i>
                Комментарии ({{ $winner->comments->count() }}) — открыть страницу
            </a>
        @endif
    </div>
</div>