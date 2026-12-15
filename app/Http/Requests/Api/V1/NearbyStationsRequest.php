<?php

declare(strict_types=1);

namespace App\Http\Requests\Api\V1;

use App\Services\DoeBaselineService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class NearbyStationsRequest extends FormRequest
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
            'lat' => ['required', 'numeric', 'between:-90,90'],
            'lng' => ['required', 'numeric', 'between:-180,180'],
            'fuel_type' => ['sometimes', 'string', Rule::in(DoeBaselineService::FUEL_GRADES)],
            'radius_km' => ['sometimes', 'numeric', 'min:0.5', 'max:50'],
            'is_24_hours' => ['sometimes', 'boolean'],
            'payment_method' => ['sometimes', 'string', 'max:64'],
            'brand' => ['sometimes', 'string', 'max:100'],
            'sort' => ['sometimes', 'string', Rule::in(['price', 'net_savings', 'distance'])],
            'refill_liters' => ['sometimes', 'numeric', 'min:1', 'max:500'],
            'km_per_liter' => ['sometimes', 'numeric', 'min:1', 'max:100'],
            'page' => ['sometimes', 'integer', 'min:1'],
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:100'],
        ];
    }
}
