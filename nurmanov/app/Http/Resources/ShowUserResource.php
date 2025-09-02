<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ShowUserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'first_name' => $this->first_name,
            'second_name' => $this->second_name,
            'email' => $this->email,
            'role' => $this->role,
            'employee_id' => $this->employee != null ? $this->employee->id : null,
            'post' => $this->chief == null ? $this->employee != null ? $this->employee->post : null : $this->chief->post,
            // $this->chief != null ? 'post' => $this->chief->post :
            'id' => $this->id,
        ];
    }
}
