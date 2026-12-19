<?php

declare(strict_types=1);

namespace App\Http\Requests\Api\V1\Auth;

use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'email' => ['required', 'string', 'email:rfc'],
            'password' => ['required', 'string'],
            'device_name' => ['sometimes', 'string', 'max:100'],
            'mfa_code' => ['sometimes', 'nullable', 'string', 'regex:/^[0-9]{6}$/'],
            'recovery_code' => ['sometimes', 'nullable', 'string', 'max:64'],
        ];
    }
}
