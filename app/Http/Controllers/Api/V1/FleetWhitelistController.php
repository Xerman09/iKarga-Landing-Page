<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\FleetWhitelistedStation;
use App\Models\User;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FleetWhitelistController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();

        if ($user->fleet_id === null) {
            return ApiResponse::success([]);
        }

        $items = FleetWhitelistedStation::query()
            ->with('station:id,name,brand,address,city,latitude,longitude,is_partner_verified')
            ->where('fleet_id', $user->fleet_id)
            ->where('is_active', true)
            ->where('is_deleted', false)
            ->orderBy('corridor_name')
            ->get()
            ->map(fn (FleetWhitelistedStation $row): array => [
                'id' => $row->id,
                'corridor_name' => $row->corridor_name,
                'station_id' => $row->station_id,
                'station' => $row->station ? [
                    'id' => $row->station->id,
                    'name' => $row->station->name,
                    'brand' => $row->station->brand,
                    'address' => $row->station->address,
                    'city' => $row->station->city,
                    'latitude' => $row->station->latitude !== null ? (float) $row->station->latitude : null,
                    'longitude' => $row->station->longitude !== null ? (float) $row->station->longitude : null,
                    'is_partner_verified' => $row->station->is_partner_verified,
                ] : null,
            ])
            ->all();

        return ApiResponse::success($items, ['fleet_id' => $user->fleet_id]);
    }
}
