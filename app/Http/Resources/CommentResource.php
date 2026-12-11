<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

// Ресурс вспомогательной сущности — комментария
class CommentResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'body' => $this->body,

            // Автор комментария
            'author' => $this->whenLoaded('user', fn () => [
                'id' => $this->user->id,
                'name' => $this->user->name,
                'username' => $this->user->username,
            ]),

            // Признак «друга»: автор комментария — друг пользователя, который делает запрос
            'is_friend' => $request->user()->hasFriend($this->user_id),

            // Данные основной сущности: к какому победителю относится комментарий
            'cup_winner' => new CupWinnerResource($this->whenLoaded('cupWinner')),

            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}