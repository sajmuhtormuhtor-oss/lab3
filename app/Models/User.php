<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Collection;
use Laravel\Passport\Contracts\OAuthenticatable;
use Laravel\Passport\HasApiTokens;

// OAuthenticatable + HasApiTokens: пользователь может получать OAuth2-токены Passport
class User extends Authenticatable implements OAuthenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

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

    // id всех друзей. Запоминаем после первого запроса,
    // чтобы для списка из 20 записей не делать 20 запросов к базе.
    private ?Collection $friendIdsCache = null;

    public function friendIds(): Collection
    {
        return $this->friendIdsCache ??= $this->friends()->pluck('users.id');
    }

    // Является ли пользователь с id $userId другом этого пользователя
    public function hasFriend(?int $userId): bool
    {
        return $userId !== null && $this->friendIds()->contains($userId);
    }
}