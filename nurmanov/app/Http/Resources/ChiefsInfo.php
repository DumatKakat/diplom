<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ChiefsInfo extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'chief_id' => $this->id,
            'first_name' => $this->user->first_name,
            'second_name' => $this->user->second_name,
            'email' => $this->user->email,
            'user_id' => $this->user->id,
            'post' => $this->post,
            'departament_id' => $this->departament != null ? $this->departament->id : null,
            'departament_name' => $this->departament != null ? $this->departament->name : null,
        ];
    }
}
