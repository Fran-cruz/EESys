<?php

namespace Electricos\Store\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class MobileRegistrationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'unique:customers,email'],
            'phone' => ['required', 'regex:/^(?:\+504)?[0-9]{8}$/', 'unique:customers,phone'],
            'password' => ['required', 'confirmed', Password::min(6)],
        ];
    }
}
