<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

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

    // Связь «многие к одному»: объект принадлежит пользователю, который его добавил
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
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