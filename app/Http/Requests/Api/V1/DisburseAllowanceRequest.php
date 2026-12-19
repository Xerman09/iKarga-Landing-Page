<?php

declare(strict_types=1);

namespace App\Http\Requests\Api\V1;

use App\Models\User;
use Illuminate\Database\Query\Builder;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DisburseAllowanceRequest extends FormRequest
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
        $user = $this->user();
        // Disbursement always targets the caller's own fleet, so the driver and
        // vehicle must belong to that fleet (no cross-tenant references).
        $fleetId = $user instanceof User ? $user->fleet_id : null;

        return [
            'driver_id' => [
                'required',
                'integer',
                Rule::exists('users', 'id')
                    ->where(fn (Builder $query) => $query
                        ->where('fleet_id', $fleetId)
                        ->where('is_deleted', false)),
            ],
            'vehicle_id' => [
                'nullable',
                'integer',
                Rule::exists('vehicles', 'id')
                    ->where(fn (Builder $query) => $query
                        ->where('fleet_id', $fleetId)
                        ->where('is_deleted', false)),
            ],
            'amount' => ['required', 'numeric', 'min:50', 'max:500000'],
            'notes' => ['nullable', 'string', 'max:255'],
        ];
    }
}
