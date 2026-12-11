<?php

namespace App\Http\Controllers;

use App\Events\FriendAdded;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class FriendController extends Controller
{
    // Добавить пользователя в друзья
    public function store(Request $request, User $user): RedirectResponse
    {
        $me = $request->user();

        if ($me->is($user)) {
            return back()->with('error', 'Нельзя добавить в друзья самого себя.');
        }

        // syncWithoutDetaching: добавит связь, если её ещё нет (дубля не будет)
        $me->friends()->syncWithoutDetaching([$user->id]);

        // Сообщаем о событии «добавил друга». Слушатель MakeFriendshipMutual
        // сразу создаст обратную связь — дружба станет обоюдной.
        FriendAdded::dispatch($me, $user);

        return back()->with('status', 'Вы и ' . $user->name . ' теперь друзья.');
    }

    // Удалить пользователя из друзей
    public function destroy(Request $request, User $user): RedirectResponse
    {
        $me = $request->user();

        // Дружба разрывается с обеих сторон: убираем и мою связь, и обратную
        $me->friends()->detach($user->id);
        $user->friends()->detach($me->id);

        return back()->with('status', $user->name . ' удалён(а) из друзей.');
    }
}