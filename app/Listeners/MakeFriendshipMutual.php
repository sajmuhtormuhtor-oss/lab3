<?php

namespace App\Listeners;

use App\Events\FriendAdded;

// Слушатель события FriendAdded: делает дружбу обоюдной.
// Laravel находит его сам — по типу параметра FriendAdded в методе handle().
class MakeFriendshipMutual
{
    public function handle(FriendAdded $event): void
    {
        // Создаём обратную связь: друг тоже добавляет пользователя в друзья.
        // syncWithoutDetaching не создаст дубль, если связь уже есть.
        $event->friend->friends()->syncWithoutDetaching([$event->user->id]);
    }
}