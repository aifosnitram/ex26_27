<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class IncidentResource extends JsonResource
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
            'titol' => $this->title,
            'descripcio' => $this->description,
            'estat' => $this->status,
            'creacio' => $this->created_at,
            'actualitzacio' => $this->updated_at,
            'usuari' => new UserResource($this->whenLoaded('user')),
            'categoria' => new CategoryResource($this->whenLoaded('category')),
        ];
    }
}
