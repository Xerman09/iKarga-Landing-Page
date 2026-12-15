<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsurePrivilegedMfaEnabled
{
    /**
     * Enforce confirmed 2FA/MFA for privileged roles (fleet_manager, pilot_viewer, super_admin).
     *
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user instanceof User && $user->requiresMandatoryMfa() && ! $user->hasConfirmedMfa()) {
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'success' => false,
                    'data' => null,
                    'meta' => [],
                    'error' => [
                        'code' => 'MFA_REQUIRED',
                        'message' => 'Multi-Factor Authentication (2FA) must be enabled and confirmed for your role.',
                    ],
                ], 403);
            }

            return redirect('/user/two-factor-authentication')
                ->with('status', 'Multi-Factor Authentication (2FA) is mandatory for your role.');
        }

        return $next($request);
    }
}
