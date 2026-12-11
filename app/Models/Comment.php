<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Comment extends Model
{
    // cup_winner_id и user_id сюда не входят: их ставим через связи, а не из формы
    protected $fillable = [
        'body',
    ];

    // Комментарий относится к одному победителю кубка
    public function cupWinner(): BelongsTo
    {
        return $this->belongsTo(CupWinner::class);
    }

    // Комментарий написал один пользователь
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}