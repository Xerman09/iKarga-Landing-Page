<?php

declare(strict_types=1);

namespace App\Http\Controllers\Partner;

use App\Http\Controllers\Controller;
use App\Models\Station;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class PartnerDashboardController extends Controller
{
    public function index(Request $request): View
    {
        /** @var User $user */
        $user = $request->user();

        $station = null;
        $availableStations = [];

        if ($user->hasRole('super_admin')) {
            $stations = Station::query()
                ->where('is_deleted', false)
                ->orderBy('name')
                ->get(['id', 'name', 'brand', 'city']);

            $availableStations = $stations->mapWithKeys(
                fn (Station $s): array => [(string) $s->id => sprintf('%s (%s — %s)', $s->name, $s->brand, $s->city)]
            )->all();

            $requestedId = $request->integer('station_id');
            $station = $requestedId > 0
                ? Station::query()->where('is_deleted', false)->findOrFail($requestedId)
                : $stations->first();
        } elseif ($user->station_id !== null) {
            $requestedId = $request->integer('station_id');
            if ($requestedId > 0 && $requestedId !== (int) $user->station_id) {
                abort(403, 'You are only authorized to manage your assigned station.');
            }

            $station = Station::query()
                ->where('is_deleted', false)
                ->find($user->station_id);
        }

        if ($station !== null) {
            Gate::forUser($user)->authorize('managePrices', $station);
        }

        return view('partner.dashboard', [
            'user' => $user,
            'station' => $station,
            'availableStations' => $availableStations,
        ]);
    }
}
