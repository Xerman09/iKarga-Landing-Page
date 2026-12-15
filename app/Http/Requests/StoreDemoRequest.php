<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreDemoRequest extends FormRequest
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
            'full_name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'string', 'email:rfc', 'max:255'],
            'organization' => ['required', 'string', 'max:160'],
            'inquiry_type' => ['required', 'string', Rule::in(['fleet_operator', 'station_partner', 'dotr_lgu_pilot', 'puv_cooperative'])],
            'city' => ['nullable', 'string', 'max:120'],
            'fleet_size' => ['nullable', 'integer', 'min:1', 'max:50000'],
            'message' => ['nullable', 'string', 'max:2000'],
            'consent_accepted' => ['accepted'],
            'cf-turnstile-response' => ['nullable', 'string'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'consent_accepted.accepted' => 'You must explicitly agree to the Data Privacy Notice (RA 10173) before submitting.',
        ];
    }
}
