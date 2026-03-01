<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BulkWelcomeEmailRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'user_ids' => ['required', 'array', 'min:1'],
            'user_ids.*' => ['required', 'integer'],
        ];
    }

    public function messages(): array
    {
        return [
            'user_ids.required' => 'You must provide at least one user ID.',
            'user_ids.*.integer' => 'Each user ID must be an integer.',
        ];
    }
}
