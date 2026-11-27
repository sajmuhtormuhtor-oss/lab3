@php
    $isEdit = $winner->exists;
    $currentYear = now()->year;
    $today = now()->format('Y-m-d');
@endphp

<div class="row">
    <div class="col-lg-8">
        <form method="POST" action="{{ $action }}" enctype="multipart/form-data"
              class="needs-validation" novalidate>
            @csrf
            @if ($isEdit)
                @method('PUT')
            @endif

            <div class="row g-3">
                <div class="col-md-6">
                    <label for="year" class="form-label">Год</label>
                    <input type="number" id="year" name="year" min="0" max="{{ $currentYear }}" required
                           class="form-control @error('year') is-invalid @enderror"
                           value="{{ old('year', $winner->year) }}">
                    <div class="invalid-feedback">
                        @error('year') {{ $message }} @else Введите год от 0 до {{ $currentYear }}. @enderror
                    </div>
                </div>

                <div class="col-md-6">
                    <label for="final_date" class="form-label">Дата начала финала</label>
                    <input type="date" id="final_date" name="final_date" max="{{ $today }}" required
                           class="form-control @error('final_date') is-invalid @enderror"
                           value="{{ old('final_date', $winner->final_date?->format('Y-m-d')) }}">
                    <div class="invalid-feedback">
                        @error('final_date') {{ $message }} @else Укажите дату не позже сегодняшней. @enderror
                    </div>
                </div>

                <div class="col-md-6">
                    <label for="venue" class="form-label">Место проведения (город)</label>
                    <input type="text" id="venue" name="venue" maxlength="100" required
                           class="form-control @error('venue') is-invalid @enderror"
                           value="{{ old('venue', $winner->venue) }}">
                    <div class="invalid-feedback">
                        @error('venue') {{ $message }} @else Укажите город проведения. @enderror
                    </div>
                </div>

                <div class="col-md-6">
                    <label for="country" class="form-label">Страна проведения</label>
                    <input type="text" id="country" name="country" maxlength="100" required
                           class="form-control @error('country') is-invalid @enderror"
                           value="{{ old('country', $winner->country) }}">
                    <div class="invalid-feedback">
                        @error('country') {{ $message }} @else Укажите страну проведения. @enderror
                    </div>
                </div>

                <div class="col-md-6">
                    <label for="winner" class="form-label">Победитель кубка</label>
                    <input type="text" id="winner" name="winner" maxlength="100" required
                           class="form-control @error('winner') is-invalid @enderror"
                           value="{{ old('winner', $winner->winner) }}">
                    <div class="invalid-feedback">
                        @error('winner') {{ $message }} @else Укажите название команды. @enderror
                    </div>
                </div>

                <div class="col-md-6">
                    <label for="winner_country" class="form-label">Страна победителя</label>
                    <input type="text" id="winner_country" name="winner_country" maxlength="100" required
                           class="form-control @error('winner_country') is-invalid @enderror"
                           value="{{ old('winner_country', $winner->winner_country) }}">
                    <div class="invalid-feedback">
                        @error('winner_country') {{ $message }} @else Укажите страну победителя. @enderror
                    </div>
                </div>

                <div class="col-12">
                    <label for="description" class="form-label">Описание</label>
                    <textarea id="description" name="description" rows="5" maxlength="3000"
                              class="form-control @error('description') is-invalid @enderror">{{ old('description', $winner->description) }}</textarea>
                    <div class="invalid-feedback">
                        @error('description') {{ $message }} @else Описание слишком длинное. @enderror
                    </div>
                </div>

                <div class="col-12">
                    <label for="logo" class="form-label">Логотип победителя</label>
                    <input type="file" id="logo" name="logo" accept="image/png,image/jpeg,image/webp"
                           @if (! $isEdit) required @endif
                           class="form-control @error('logo') is-invalid @enderror">
                    <div class="form-text">
                        PNG, JPG или WEBP до 2 МБ. Картинка будет уменьшена под размеры карточки.
                        @if ($isEdit) Если файл не выбирать, останется прежний логотип. @endif
                    </div>
                    <div class="invalid-feedback">
                        @error('logo') {{ $message }} @else Выберите файл изображения. @enderror
                    </div>

                    @if ($isEdit && $winner->logo_url)
                        <img src="{{ $winner->logo_url }}" class="img-fluid modal-logo mt-3"
                             alt="Текущий логотип">
                    @endif
                </div>
            </div>

            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-accent">Сохранить</button>
                <a href="{{ route('cup-winners.index') }}" class="btn btn-outline-secondary">Отмена</a>
            </div>
        </form>
    </div>
</div>