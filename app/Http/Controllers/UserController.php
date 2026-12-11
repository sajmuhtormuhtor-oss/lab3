<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\View\View;

class UserController extends Controller
{
    // Список всех пользователей (с количеством объектов у каждого)
    public function index(): View
    {
        $users = User::withCount('cupWinners')->orderBy('id')->get();

        return view('users.index', compact('users'));
    }

    // Объекты одного пользователя: /users/2
    public function show(User $user): View
    {
        $winners = $user->cupWinners()->with('user')->orderBy('year')->get();

        return view('users.show', compact('user', 'winners'));
    }
}