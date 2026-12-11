<?php

namespace App\Http\Controllers;

use App\Models\CupWinner;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    // Добавление комментария к объекту (к своему или чужому — любой вошедший пользователь)
    public function store(Request $request, CupWinner $cupWinner): RedirectResponse
    {
        $data = $request->validate([
            'body' => ['required', 'string', 'max:1000'],
        ], [
            'body.required' => 'Напишите текст комментария.',
            'body.max' => 'Комментарий не должен быть длиннее :max символов.',
        ]);

        // make() создаёт комментарий уже привязанным к объекту (cup_winner_id),
        // associate() привязывает автора (user_id), save() записывает в базу
        $comment = $cupWinner->comments()->make($data);
        $comment->user()->associate($request->user());
        $comment->save();

        // Возвращаемся на страницу объекта, сразу к блоку комментариев
        return redirect(route('cup-winners.show', $cupWinner) . '#comments')
            ->with('status', 'Комментарий добавлен.');
    }
}