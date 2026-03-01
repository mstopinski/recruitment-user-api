<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreEmailRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'email' => [
                'required', 'email:rfc', 'max:255',
                Rule::unique('emails')->where('user_id', $this->route('user')->id),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'email.unique' => 'This email is already assigned to this user.',
        ];
    }
}
