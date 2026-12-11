<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_admin' => 'boolean',
        ];
    }

    // Связь «один ко многим»: у пользователя много добавленных им объектов
    public function cupWinners(): HasMany
    {
        return $this->hasMany(CupWinner::class);
    }

    // Связь «один ко многим»: комментарии, которые написал пользователь
    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    // Связь «многие ко многим»: кого этот пользователь добавил в друзья.
    // Таблица friendships: user_id — этот пользователь, friend_id — его друг.
    public function friends(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'friendships', 'user_id', 'friend_id')
            ->withTimestamps();
    }

    // Обратная сторона: кто добавил этого пользователя к себе в друзья
    public function friendOf(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'friendships', 'friend_id', 'user_id')
            ->withTimestamps();
    }

    // Есть ли пользователь $user среди друзей этого пользователя
    public function isFriendWith(User $user): bool
    {
        return $this->friends()->whereKey($user->id)->exists();
    }
}