<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class UserController extends Controller
{
    // Список всех пользователей (с количеством объектов у каждого)
    public function index(Request $request): View
    {
        $users = User::withCount('cupWinners')->orderBy('id')->get();

        // id моих друзей: по ним шаблон решает, какую кнопку показать
        $friendIds = $request->user()->friends()->pluck('users.id');

        return view('users.index', compact('users', 'friendIds'));
    }

    // Объекты одного пользователя: /users/anna
    public function show(User $user): View
    {
        $query = $user->cupWinners()->with('user')->withCount('comments')->orderBy('year');

        // Сам пользователь и администратор видят ещё и удалённые объекты
        $showTrashed = Gate::allows('view-trashed-cup-winners', $user);
        if ($showTrashed) {
            $query->withTrashed();
        }

        $winners = $query->get();

        // Друзья этого пользователя (для списка на странице)
        $friends = $user->friends()->orderBy('name')->get();

        return view('users.show', compact('user', 'winners', 'showTrashed', 'friends'));
    }
}