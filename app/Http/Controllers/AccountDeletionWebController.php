<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\AccountErasureService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AccountDeletionWebController extends Controller
{
    public function __construct(
        private readonly AccountErasureService $erasureService
    ) {}

    public function destroy(Request $request): RedirectResponse
    {
        $request->validate([
            'confirmation' => ['required', 'string', 'in:DELETE'],
            'password' => ['required', 'string', 'current_password:web'],
        ]);

        /** @var User $user */
        $user = $request->user();
        $this->erasureService->eraseAccount($user);

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('landing')
            ->with('status', 'Your account and personal data have been permanently erased under RA 10173.');
    }
}
