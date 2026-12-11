<?php

namespace App\Http\Controllers;

use App\Models\CupWinner;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FeedController extends Controller
{
    // Лента: объекты, которые добавили друзья текущего пользователя
    public function index(Request $request): View
    {
        $me = $request->user();

        // id всех моих друзей (подзапрос к таблице friendships)
        $friendIds = $me->friends()->select('users.id');

        $winners = CupWinner::whereIn('user_id', $friendIds)
            ->with('user')
            ->withCount('comments')
            ->latest()          // по дате создания: сначала самые новые
            ->get();

        $hasFriends = $me->friends()->exists();

        return view('feed', compact('winners', 'hasFriends'));
    }
}