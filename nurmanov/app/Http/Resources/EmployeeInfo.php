<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EmployeeInfo extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'employee_id' => $this->id,
            'first_name' => $this->user->first_name,
            'second_name' => $this->user->second_name,
            'email' => $this->user->email,
            'departament_id' => $this->departament_id,
            'departament_name' => $this->departament->name,
            'post' => $this->post,
            'user_id' => $this->user->id,
            'courses_count' => $this->courses_count,
            'courses' => $this->courses,
            'role' => $this->user->role,
            'tasks' => $this->tasks,
            'completed_count' => $this->completed_count,
            'tasks_count' => $this->tasks_count,
        ];
    }
}
