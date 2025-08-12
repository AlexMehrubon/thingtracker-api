<?php

namespace Modules\Auth\Http\Requests;

use App\Interfaces\DTO\IDtoConvertible;
use App\Interfaces\DTO\IDto;
use Illuminate\Foundation\Http\FormRequest;
use Modules\Auth\DTO\RegisterDto;

class RegisterRequest extends FormRequest implements IDtoConvertible
{
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'password_confirmation' => 'required|same:password'
        ];
    }

    public function authorize(): bool
    {
        return true;
    }

    public function toDto(): RegisterDto
    {
        return RegisterDto::fromCollection(collect($this->validated()));
    }

    public function messages(): array
    {
        return [
            'name.required' => __('The name field is required'),
            'name.string' => __('The name must be a string'),
            'name.max' => __('The name may not be greater than :max characters'),

            'email.required' => __('The email field is required'),
            'email.string' => __('The email must be a string'),
            'email.email' => __('Please enter a valid email address'),
            'email.max' => __('The email may not be greater than :max characters'),
            'email.unique' => __('This email is already taken'),

            'password.required' => __('The password field is required'),
            'password.string' => __('The password must be a string'),
            'password.min' => __('The password must be at least :min characters'),

            'password_confirmation.required' => __('Password confirmation is required'),
            'password_confirmation.same' => __('Password confirmation does not match')
        ];
    }
}
