<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsurePartnerRole
{
    /**
     * Restrict Station Partner Console routes to station_staff and super_admin roles.
     *
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user instanceof User || ! $user->hasAnyRole(['station_staff', 'super_admin'])) {
            abort(403, 'Access restricted to authorized Station Partners and Super Admins.');
        }

        return $next($request);
    }
}
