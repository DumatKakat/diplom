<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserInfo extends JsonResource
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
            'birth_date' => $this->birth_date,
            // 'post' => $this->chief == null ? $this->employee->post != null ? $this->employee->post : 'admin' : $this->cheif->post,
        ];
    }
}
