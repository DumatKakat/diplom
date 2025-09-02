<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class Employee extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'first_name' => $this->user->first_name,
            'second_name' => $this->user->second_name,
            'email' => $this->user->email,
            'post' => $this->post,
            'employee_id' => $this->id,
        ];
    }
}
