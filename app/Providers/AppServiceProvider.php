<?php

namespace App\Providers;

use App\Models\CupWinner;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // ---------- Gates: правила доступа к объектам ----------
        // Gate получает текущего пользователя и (если нужно) объект,
        // и возвращает true (можно) или false (нельзя).

        // Создавать объекты может любой вошедший пользователь
        Gate::define('create-cup-winner', fn (User $user) => true);

        // Редактировать: автор объекта или администратор
        Gate::define('update-cup-winner', function (User $user, CupWinner $winner) {
            return $user->is_admin || $winner->user_id === $user->id;
        });

        // Мягко удалить: автор объекта или администратор
        Gate::define('delete-cup-winner', function (User $user, CupWinner $winner) {
            return $user->is_admin || $winner->user_id === $user->id;
        });

        // Восстановить и удалить навсегда: только администратор
        Gate::define('restore-cup-winner', fn (User $user) => $user->is_admin);
        Gate::define('force-delete-cup-winner', fn (User $user) => $user->is_admin);

        // Видеть удалённые объекты пользователя: сам этот пользователь или администратор
        Gate::define('view-trashed-cup-winners', function (User $user, User $owner) {
            return $user->is_admin || $user->id === $owner->id;
        });
    }
}