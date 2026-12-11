<?php

namespace App\Events;

use App\Models\User;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

// Событие «пользователь добавил друга».
// Само по себе ничего не делает: только сообщает, кто кого добавил.
// Что делать дальше, решают слушатели (Listeners).
class FriendAdded
{
    use Dispatchable, SerializesModels;

    public function __construct(
        public User $user,    // кто добавил
        public User $friend,  // кого добавил
    ) {
    }
}