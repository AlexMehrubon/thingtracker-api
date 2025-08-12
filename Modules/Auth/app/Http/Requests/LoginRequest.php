<?php

namespace Modules\Auth\Http\Requests;

use App\Interfaces\DTO\IDtoConvertible;
use Illuminate\Foundation\Http\FormRequest;
use Modules\Auth\DTO\LoginDto;

class LoginRequest extends FormRequest implements IDtoConvertible
{

    public function rules(): array
    {
        return [
            'email' => 'required|email|exists:users',
            'password' => 'required|min:8'
        ];
    }

    public function authorize(): bool
    {
        return true;
    }


    public function toDto(): LoginDto
    {
        return LoginDto::fromCollection(collect($this->validated()));
    }

    public function messages(): array
    {
        return [
            'email.required' => __('The email field is required'),
            'email.email' => __('Please enter a valid email address'),
            'email.exist' => __('No user found with this email address'),
            'password.required' => __('The password field is required'),
            'password.min' => __('The password must be at least :min characters'),
        ];
    }
}
