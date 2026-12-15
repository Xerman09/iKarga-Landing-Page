<?php

declare(strict_types=1);

namespace App\Http\Controllers\Fleet;

use App\Http\Controllers\Controller;
use App\Models\Fleet;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class FleetDashboardController extends Controller
{
    public function index(Request $request): View
    {
        /** @var User $user */
        $user = $request->user();

        $fleet = null;
        $availableFleets = [];

        if ($user->hasRole('super_admin')) {
            $fleets = Fleet::query()
                ->where('is_deleted', false)
                ->orderBy('name')
                ->get(['id', 'name', 'code', 'city']);

            $availableFleets = $fleets->mapWithKeys(
                fn (Fleet $f): array => [(string) $f->id => sprintf('%s (%s)', $f->name, $f->code)]
            )->all();

            $requestedId = $request->integer('fleet_id');
            $fleet = $requestedId > 0
                ? Fleet::query()->where('is_deleted', false)->findOrFail($requestedId)
                : $fleets->first();
        } elseif ($user->fleet_id !== null) {
            $requestedId = $request->integer('fleet_id');
            if ($requestedId > 0 && $requestedId !== (int) $user->fleet_id) {
                abort(403, 'You are only authorized to access your assigned fleet.');
            }

            $fleet = Fleet::query()
                ->where('is_deleted', false)
                ->find($user->fleet_id);
        }

        if ($fleet !== null) {
            Gate::forUser($user)->authorize('view', $fleet);
        }

        return view('fleet.dashboard', [
            'user' => $user,
            'fleet' => $fleet,
            'availableFleets' => $availableFleets,
        ]);
    }
}
