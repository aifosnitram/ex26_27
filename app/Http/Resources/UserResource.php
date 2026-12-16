<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Carbon\Carbon;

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
            'cognom' => $this->last_name,
            'email' => $this->email,
            'role' => $this->role->name,
            'creacio' => Carbon::parse($this->created_at)->format("d-m-Y h:m:s"),
            'incidents' => IncidentResource::collection($this->whenLoaded('incidents')), 
            'categories' => CategoryResource::collection($this->whenLoaded('categories'))
        ];
    }
}
