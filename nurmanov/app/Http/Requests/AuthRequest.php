<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AuthRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'email' => 'required|exists:users,email|email:rfc,dns',
            'password' => 'required|min:6',
        ];
    }
}
