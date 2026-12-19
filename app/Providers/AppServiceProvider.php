<?php

declare(strict_types=1);

namespace App\Providers;

use App\Http\Middleware\EnsurePrivilegedMfaEnabled;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Livewire\Livewire;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Livewire::forceAssetInjection();

        // Re-apply the MFA gate on Livewire update requests from MFA-protected pages.
        Livewire::addPersistentMiddleware([EnsurePrivilegedMfaEnabled::class]);

        // Reject passwords found in known breach corpora (HIBP k-anonymity range API).
        Password::defaults(function (): Password {
            $rule = Password::min(8);

            return config('auth.password_breach_check') ? $rule->uncompromised() : $rule;
        });

        RateLimiter::for('auth', function (Request $request): Limit {
            $identifier = Str::lower((string) $request->input('email', 'guest'));
            $key = $identifier.'|'.$request->ip();

            return Limit::perMinute(5)
                ->by($key)
                ->response(function (Request $req, array $headers) {
                    if ($req->expectsJson() || $req->is('api/*')) {
                        return response()->json([
                            'success' => false,
                            'data' => null,
                            'meta' => [
                                'retry_after' => (int) ($headers['Retry-After'] ?? 60),
                            ],
                            'error' => [
                                'code' => 'RATE_LIMITED',
                                'message' => 'Too many authentication attempts. Please try again later.',
                            ],
                        ], 429, $headers);
                    }

                    abort(429, 'Too many authentication attempts. Please try again later.', $headers);
                });
        });

        RateLimiter::for('reports', function (Request $request): Limit {
            $user = $request->user();
            $key = ($user !== null ? (string) $user->id : 'guest').'|'.$request->ip();

            return Limit::perMinute(20)->by($key);
        });
    }
}
