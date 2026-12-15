<?php

declare(strict_types=1);

namespace App\Http\Requests\Api\V1;

use App\Support\CurrencyFormatter;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePreferencesRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'timezone' => ['sometimes', 'string', 'timezone:all'],
            'currency' => ['sometimes', 'string', Rule::in(CurrencyFormatter::supportedCodes())],
            'default_fuel_type' => ['sometimes', 'string', Rule::in(['diesel', 'unleaded_91', 'premium_95', 'premium_97', 'kerosene'])],
        ];
    }
}
