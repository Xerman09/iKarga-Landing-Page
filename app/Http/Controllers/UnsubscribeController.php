<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Contracts\View\View;

class UnsubscribeController extends Controller
{
    public function __invoke(string $token): View
    {
        $user = User::query()
            ->where('unsubscribe_token', $token)
            ->where('is_deleted', false)
            ->firstOrFail();

        $user->forceFill([
            'marketing_opt_in' => false,
            'email_unsubscribed_at' => now(),
        ])->save();

        AuditLog::query()->create([
            'actor_id' => $user->id,
            'action' => 'privacy.email_unsubscribed',
            'auditable_type' => User::class,
            'auditable_id' => $user->id,
            'new_values' => [
                'marketing_opt_in' => false,
            ],
        ]);

        return view('legal.unsubscribed', [
            'email' => $user->email,
        ]);
    }
}
