<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CommentResource;
use App\Models\Comment;
use App\Models\CupWinner;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Gate;

// REST API для вспомогательной сущности — комментариев
class CommentController extends Controller
{
    // Связи, которые загружаем всегда: автор комментария,
    // объект (основная сущность) и владелец объекта
    private const RELATIONS = ['user', 'cupWinner.user'];

    // GET /api/comments — все комментарии (сначала новые)
    // GET /api/comments?cup_winner_id=1 — комментарии одного объекта
    public function index(Request $request): AnonymousResourceCollection
    {
        $comments = Comment::with(self::RELATIONS)
            ->when($request->filled('cup_winner_id'),
                fn ($query) => $query->where('cup_winner_id', $request->integer('cup_winner_id')))
            ->latest()
            ->get();

        return CommentResource::collection($comments);
    }

    // GET /api/comments/{id} — один комментарий
    public function show(Comment $comment): CommentResource
    {
        return new CommentResource($comment->load(self::RELATIONS));
    }

    // POST /api/cup-winners/{id}/comments — добавить комментарий к объекту
    public function store(Request $request, CupWinner $cupWinner): JsonResponse
    {
        $data = $request->validate(['body' => ['required', 'string', 'max:1000']]);

        $comment = $cupWinner->comments()->make($data);
        $comment->user()->associate($request->user());
        $comment->save();

        return (new CommentResource($comment->load(self::RELATIONS)))
            ->response()
            ->setStatusCode(201);
    }

    // PUT /api/comments/{id} — изменить комментарий (только автор или администратор)
    public function update(Request $request, Comment $comment): CommentResource
    {
        Gate::authorize('update-comment', $comment);

        $comment->update($request->validate(['body' => ['required', 'string', 'max:1000']]));

        return new CommentResource($comment->load(self::RELATIONS));
    }
}