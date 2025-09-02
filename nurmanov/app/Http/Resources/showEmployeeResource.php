<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class showEmployeeResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        // if ($this->employee != null) {
        return [
                'name' => $this,
                // 'post' => $this->chief != null ? $this->chief->post : $this->employee->post,
                // 'inn' => $this->chief != null ? $this->chief->inn : $this->employee->inn,
            ];
        // }
    }
}
