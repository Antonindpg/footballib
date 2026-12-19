<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EventResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'       => $this->id,
            'partit'   => $this->homeTeam->name . ' vs ' . $this->awayTeam->name,
            'resultat' => $this->goals_home . ' - ' . $this->goals_away,
            'data'     => $this->day,
            'hora'     => $this->hour,
            'mitjana' => $this->count_score > 0
                ? round($this->total_score / $this->count_score, 2)
                : null,
            'comments' => CommentResource::collection($this->whenLoaded('comments')),
        ];
    }
}
