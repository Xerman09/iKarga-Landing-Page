<?php

declare(strict_types=1);

namespace App\Http\Requests\Api\V1;

use App\Services\DoeBaselineService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePriceReportRequest extends FormRequest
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
            'mode' => ['sometimes', 'string', Rule::in(['confirm', 'manual', 'photo'])],
            'fuel_type' => ['required_without:image', 'nullable', 'string', Rule::in(DoeBaselineService::FUEL_GRADES)],
            'reported_price' => ['required_without:image', 'nullable', 'numeric', 'min:1', 'max:500'],
            'image' => [
                'nullable',
                'file',
                'mimetypes:image/jpeg,image/png,image/webp',
                'max:5120',
            ],
        ];
    }
}
