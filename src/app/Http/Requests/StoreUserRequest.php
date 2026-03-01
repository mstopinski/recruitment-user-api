<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'phone_number' => ['required', 'string', 'max:20', 'regex:/^\+?[0-9\s\-]{7,20}$/', 'unique:users,phone_number'],
            'emails' => ['required', 'array', 'min:1'],
            'emails.*' => ['required', 'email:rfc', 'max:255', 'distinct:strict'],
        ];
    }

    public function messages(): array
    {
        return [
            'phone_number.regex' => 'Phone number must be a valid format (e.g. +48123456789).',
            'phone_number.unique' => 'This phone number is already registered.',
            'emails.*.email' => 'Each email must be a valid email address.',
            'emails.*.distinct' => 'Duplicate email addresses are not allowed.',
        ];
    }
}
