<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

// Ресурс решает, какие поля объекта и в каком виде попадут в JSON-ответ API
class CupWinnerResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'year' => $this->year,
            'final_date' => $this->final_date?->format('Y-m-d'),
            'venue' => $this->venue,
            'country' => $this->country,
            'winner' => $this->winner,
            'winner_country' => $this->winner_country,
            'description' => $this->description,
            'logo_url' => $this->logo_url,

            // Владелец записи (если связь user загружена)
            'owner' => $this->whenLoaded('user', fn () => $this->user ? [
                'id' => $this->user->id,
                'name' => $this->user->name,
                'username' => $this->user->username,
            ] : null),

            // Признак «друга»: владелец записи — друг пользователя, который делает запрос
            'is_friend' => $request->user()->hasFriend($this->user_id),

            // Число комментариев и сами комментарии — только если их загрузили
            'comments_count' => $this->whenCounted('comments'),
            'comments' => CommentResource::collection($this->whenLoaded('comments')),

            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}