<?php

declare(strict_types=1);

namespace App\Http\Requests\Api\V1\Auth;

use App\Support\CurrencyFormatter;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class RegisterRequest extends FormRequest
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
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'string', 'email:rfc', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'confirmed', Password::default()->mixedCase()->numbers()],
            'timezone' => ['sometimes', 'string', 'timezone:all'],
            'currency' => ['sometimes', 'string', Rule::in(CurrencyFormatter::supportedCodes())],
            'default_fuel_type' => ['sometimes', 'string', Rule::in(['diesel', 'unleaded_91', 'premium_95', 'premium_97', 'kerosene'])],
            'device_name' => ['sometimes', 'string', 'max:100'],
        ];
    }
}
