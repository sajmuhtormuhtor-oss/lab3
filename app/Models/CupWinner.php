<?php

namespace App\Models;

use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class CupWinner extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'year',
        'venue',
        'country',
        'winner',
        'winner_country',
        'logo',
        'final_date',
        'description',
    ];

    // ---------- Проверка прав на уровне модели (Events + Closures) ----------
    // Laravel вызывает эти функции сам перед сохранением, удалением и восстановлением.
    // Даже если кто-то обойдёт контроллер, модель не даст изменить чужой объект.
    // Проверка идёт только когда есть вошедший пользователь: в tinker и сидерах его нет.
    protected static function booted(): void
    {
        // Перед созданием: если автор не указан, ставим текущего пользователя
        static::creating(function (CupWinner $winner) {
            $winner->user_id ??= Auth::id();
        });

        // Перед изменением
        static::updating(function (CupWinner $winner) {
            static::check('update-cup-winner', $winner);
        });

        // Перед удалением: мягким (delete) или полным (forceDelete)
        static::deleting(function (CupWinner $winner) {
            $ability = $winner->isForceDeleting() ? 'force-delete-cup-winner' : 'delete-cup-winner';
            static::check($ability, $winner);

            // При мягком удалении запоминаем, кто удалил.
            // saveQuietly — сохранить без повторного вызова событий модели.
            if (! $winner->isForceDeleting()) {
                $winner->deleted_by = Auth::id();
                $winner->saveQuietly();
            }
        });

        // Перед восстановлением мягко удалённого объекта
        static::restoring(function (CupWinner $winner) {
            static::check('restore-cup-winner', $winner);

            // Объект снова активен — «кто удалил» больше не нужно
            $winner->deleted_by = null;
        });
    }

    // Спрашивает у Gate, можно ли текущему пользователю это действие. Если нельзя, будет ошибка 403.
    private static function check(string $ability, CupWinner $winner): void
    {
        if (Auth::check() && Gate::denies($ability, $winner)) {
            throw new AuthorizationException('У вас нет прав на это действие.');
        }
    }

    // Связь «многие к одному»: объект принадлежит пользователю, который его добавил
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Кто удалил объект (колонка deleted_by)
    public function deletedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'deleted_by');
    }

    // Связь «один ко многим»: у объекта много комментариев (сначала старые)
    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class)->oldest();
    }

    // Дата финала: при записи принимаем "11.01.2019" или "2019-01-11"
    // и сохраняем в формате БД, при чтении отдаём объект Carbon.
    protected function finalDate(): Attribute
    {
        return Attribute::make(
            get: fn (?string $value) => $value ? Carbon::parse($value) : null,
            set: fn ($value) => $value ? Carbon::parse($value)->format('Y-m-d') : null,
        );
    }

    // Название победителя: лишние пробелы по краям убираются при записи
    protected function winner(): Attribute
    {
        return Attribute::make(
            set: fn ($value) => trim($value),
        );
    }

    // Адрес логотипа для страницы: файл лежит в storage/app/public/...
    protected function logoUrl(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->logo ? asset('storage/' . $this->logo) : null,
        );
    }
}