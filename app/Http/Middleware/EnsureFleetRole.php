<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureFleetRole
{
    /**
     * Restrict Fleet Operator Portal routes to fleet_manager and super_admin roles.
     *
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user instanceof User || ! $user->hasAnyRole(['fleet_manager', 'super_admin'])) {
            abort(403, 'Access restricted to authorized Fleet Managers and Super Admins.');
        }

        return $next($request);
    }
}
