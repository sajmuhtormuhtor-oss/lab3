<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CupWinnerResource;
use App\Models\CupWinner;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

// REST API для основной сущности. Отвечает JSON, а не HTML-страницами.
class CupWinnerController extends Controller
{
    // GET /api/cup-winners — список всех объектов
    public function index(): AnonymousResourceCollection
    {
        $winners = CupWinner::with('user')->withCount('comments')->orderBy('year')->get();

        return CupWinnerResource::collection($winners);
    }

    // GET /api/cup-winners/{id} — один объект вместе с комментариями
    public function show(CupWinner $cupWinner): CupWinnerResource
    {
        $cupWinner->load(['user', 'comments.user'])->loadCount('comments');

        return new CupWinnerResource($cupWinner);
    }

    // POST /api/cup-winners — добавить объект (автором станет владелец токена)
    public function store(Request $request): JsonResponse
    {
        Gate::authorize('create-cup-winner');

        $data = $request->validate($this->rules());

        $winner = $request->user()->cupWinners()->create($data);
        $winner->load('user')->loadCount('comments');

        // 201 Created — стандартный код ответа при создании записи
        return (new CupWinnerResource($winner))->response()->setStatusCode(201);
    }

    // PUT /api/cup-winners/{id} — изменить объект (только автор или администратор)
    public function update(Request $request, CupWinner $cupWinner): CupWinnerResource
    {
        Gate::authorize('update-cup-winner', $cupWinner);

        $data = $request->validate($this->rules($cupWinner));

        $cupWinner->update($data);
        $cupWinner->load('user')->loadCount('comments');

        return new CupWinnerResource($cupWinner);
    }

    // Правила проверки. При изменении (PUT) поля можно передавать не все: sometimes.
    private function rules(?CupWinner $winner = null): array
    {
        $required = $winner ? 'sometimes' : 'required';

        return [
            'year' => [
                $required, 'integer', 'between:0,' . now()->year,
                Rule::unique('cup_winners', 'year')->ignore($winner?->id)->whereNull('deleted_at'),
            ],
            'final_date' => [$required, 'date', 'before_or_equal:today'],
            'venue' => [$required, 'string', 'max:100'],
            'country' => [$required, 'string', 'max:100'],
            'winner' => [$required, 'string', 'max:100'],
            'winner_country' => [$required, 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:3000'],
        ];
    }
}