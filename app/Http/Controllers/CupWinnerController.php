<?php

namespace App\Http\Controllers;

use App\Models\CupWinner;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CupWinnerController extends Controller
{
    // Максимальные размеры логотипа под вёрстку карточки (с запасом для чёткости)
    private const LOGO_MAX_WIDTH = 400;
    private const LOGO_MAX_HEIGHT = 300;

    // Список всех объектов
    public function index(): View
    {
        // with('user') сразу подгружает авторов, чтобы не делать запрос на каждую карточку
        // withCount('comments') добавляет поле comments_count — число комментариев
        $winners = CupWinner::with('user')->withCount('comments')->orderBy('year')->get();

        return view('cup-winners.index', compact('winners'));
    }

    // Страница с пустой формой
    public function create(): View
    {
        Gate::authorize('create-cup-winner');

        return view('cup-winners.create', ['winner' => new CupWinner()]);
    }

    // Сохранение нового объекта
    public function store(Request $request): RedirectResponse
    {
        Gate::authorize('create-cup-winner');

        $data = $this->validated($request);
        $data['logo'] = $this->storeLogo($request->file('logo'));

        // Создаём объект через связь: Laravel сам запишет user_id текущего пользователя
        $winner = $request->user()->cupWinners()->create($data);

        return redirect()
            ->route('cup-winners.index')
            ->with('status', 'Объект «' . $winner->winner . '» добавлен.');
    }

    // Подробная информация: фрагмент для окна (AJAX) или полная страница
    public function show(Request $request, CupWinner $cupWinner): View
    {
        $view = $request->ajax() ? 'cup-winners._details' : 'cup-winners.show';

        // Сразу загружаем комментарии вместе с их авторами
        $cupWinner->load('comments.user');

        // id друзей текущего пользователя: их комментарии подсветим.
        // Гостю подсвечивать нечего — пустая коллекция.
        $friendIds = $request->user()?->friends()->pluck('users.id') ?? collect();

        return view($view, ['winner' => $cupWinner, 'friendIds' => $friendIds]);
    }

    // Страница редактирования (та же форма, но с данными объекта)
    public function edit(CupWinner $cupWinner): View
    {
        // Чужой объект: Gate::authorize сразу вернёт ошибку 403
        Gate::authorize('update-cup-winner', $cupWinner);

        return view('cup-winners.edit', ['winner' => $cupWinner]);
    }

    // Сохранение изменений
    public function update(Request $request, CupWinner $cupWinner): RedirectResponse
    {
        Gate::authorize('update-cup-winner', $cupWinner);

        $data = $this->validated($request, $cupWinner);

        if ($request->hasFile('logo')) {
            $newLogo = $this->storeLogo($request->file('logo'));

            // Старый файл логотипа больше не нужен
            if ($cupWinner->logo) {
                Storage::disk('public')->delete($cupWinner->logo);
            }

            $data['logo'] = $newLogo;
        } else {
            unset($data['logo']); // файл не выбран: оставляем прежний логотип
        }

        $cupWinner->update($data);

        return redirect()
            ->route('cup-winners.index')
            ->with('status', 'Объект «' . $cupWinner->winner . '» обновлён.');
    }

    // Удаление (Soft Delete)
    public function destroy(CupWinner $cupWinner): RedirectResponse
    {
        Gate::authorize('delete-cup-winner', $cupWinner);

        $cupWinner->delete();

        // back(): вернуться туда, откуда нажали (общий список или страница пользователя)
        return back()->with('status', 'Объект «' . $cupWinner->winner . '» удалён.');
    }

    // Восстановление мягко удалённого объекта (только администратор)
    public function restore(CupWinner $cupWinner): RedirectResponse
    {
        Gate::authorize('restore-cup-winner', $cupWinner);

        // Пока объект был удалён, этот год мог занять другой победитель
        if (CupWinner::where('year', $cupWinner->year)->exists()) {
            return back()->with('error', 'Нельзя восстановить: победитель за ' . $cupWinner->year . ' год уже есть.');
        }

        $cupWinner->restore();

        return back()->with('status', 'Объект «' . $cupWinner->winner . '» восстановлен.');
    }

    // Удаление без возврата (только администратор)
    public function forceDestroy(CupWinner $cupWinner): RedirectResponse
    {
        Gate::authorize('force-delete-cup-winner', $cupWinner);

        $cupWinner->forceDelete();

        // Запись удалена из базы, файл логотипа больше не нужен
        if ($cupWinner->logo) {
            Storage::disk('public')->delete($cupWinner->logo);
        }

        return back()->with('status', 'Объект «' . $cupWinner->winner . '» удалён навсегда.');
    }

    // Валидация данных формы (Validation Rules)
    private function validated(Request $request, ?CupWinner $winner = null): array
    {
        $currentYear = now()->year;

        return $request->validate([
            'year' => [
                'required',
                'integer',
                // с нулевого года и не позже текущего
                'between:0,' . $currentYear,
                // один победитель на год, удалённые (soft delete) не считаются
                Rule::unique('cup_winners', 'year')->ignore($winner?->id)->whereNull('deleted_at'),
            ],
            // дата финала: не позже сегодняшнего дня
            'final_date' => ['required', 'date', 'before_or_equal:today'],
            'venue' => ['required', 'string', 'max:100'],
            'country' => ['required', 'string', 'max:100'],
            'winner' => ['required', 'string', 'max:100'],
            'winner_country' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:3000'],
            // при создании логотип обязателен, при редактировании нет
            'logo' => [$winner ? 'nullable' : 'required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], $this->messages(), $this->attributes());
    }

    // Уменьшает картинку под параметры вёрстки и сохраняет в storage/app/public/logos
    private function storeLogo(UploadedFile $file): string
    {
        $path = $file->getRealPath();
        [$width, $height, $type] = getimagesize($path);

        $source = match ($type) {
            IMAGETYPE_JPEG => imagecreatefromjpeg($path),
            IMAGETYPE_PNG => imagecreatefrompng($path),
            IMAGETYPE_WEBP => imagecreatefromwebp($path),
        };

        // Масштаб: вписываем в 400x300, маленькие картинки не растягиваем
        $ratio = min(self::LOGO_MAX_WIDTH / $width, self::LOGO_MAX_HEIGHT / $height, 1);
        $newWidth = max(1, (int) round($width * $ratio));
        $newHeight = max(1, (int) round($height * $ratio));

        $target = imagecreatetruecolor($newWidth, $newHeight);
        imagealphablending($target, false);
        imagesavealpha($target, true);
        imagefill($target, 0, 0, imagecolorallocatealpha($target, 255, 255, 255, 127));
        imagecopyresampled($target, $source, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);

        ob_start();
        imagepng($target);
        $data = ob_get_clean();

        $name = 'logos/' . Str::uuid() . '.png';
        Storage::disk('public')->put($name, $data);

        return $name;
    }

    private function messages(): array
    {
        return [
            'required' => 'Поле «:attribute» обязательно для заполнения.',
            'integer' => 'Поле «:attribute» должно быть целым числом.',
            'between' => 'Поле «:attribute» должно быть от :min до :max.',
            'date' => 'Поле «:attribute» должно быть корректной датой.',
            'before_or_equal' => 'Поле «:attribute» не может быть позже сегодняшнего дня.',
            'max' => [
                'string' => 'Поле «:attribute» не должно быть длиннее :max символов.',
                'file' => 'Файл в поле «:attribute» не должен быть больше 2 МБ.',
            ],
            'image' => 'Файл в поле «:attribute» должен быть изображением.',
            'mimes' => 'Допустимые форматы изображения: :values.',
            'unique' => 'Победитель за этот год уже есть в списке.',
            'uploaded' => 'Не удалось загрузить файл. Размер не должен превышать 2 МБ.',
        ];
    }

    private function attributes(): array
    {
        return [
            'year' => 'Год',
            'final_date' => 'Дата начала финала',
            'venue' => 'Место проведения',
            'country' => 'Страна проведения',
            'winner' => 'Победитель',
            'winner_country' => 'Страна победителя',
            'description' => 'Описание',
            'logo' => 'Логотип',
        ];
    }
}