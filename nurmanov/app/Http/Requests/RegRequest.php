<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegRequest extends FormRequest
{
    public function rules(): array 
    {
        return [
            'first_name' => 'required',
            'second_name' => 'required',
            'email' => 'required|unique:users,email|email:rfc,dns',
            'password' => 'required|min:6',
            'birth_date' => 'required',
        ];
    }
}
