<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TaskResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'task_id' => $this->id,
            'deadline' => $this->deadline,
            'description' => $this->description,
            'first_name' => $this->user->first_name,
            'second_name' => $this->user->second_name,
            'status' => $this->status,
            'name' => $this->name,
        ];
    }
}
