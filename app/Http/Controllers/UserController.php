<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class UserController extends Controller
{
    // Список всех пользователей (с количеством объектов у каждого)
    public function index(): View
    {
        $users = User::withCount('cupWinners')->orderBy('id')->get();

        return view('users.index', compact('users'));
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

        return view('users.show', compact('user', 'winners', 'showTrashed'));
    }
}