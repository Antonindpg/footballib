<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'identificador' => $this->id,
            'nom' => $this->first_name,
            'llinatge' => $this->last_name,
            'dni' => $this->dni,
            'email' => $this->email,
            'phone' => $this->phone,
            // 'status' => $this->status,
            'role' => $this->role->name,
            'comments' => CommentResource::collection($this->whenLoaded('comments')), // utilitza 'CommentResource' per a cada post
        ];
    }
}
