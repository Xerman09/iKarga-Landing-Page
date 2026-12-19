<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\AccountErasureService;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AccountDeletionController extends Controller
{
    public function __construct(
        private readonly AccountErasureService $erasureService
    ) {}

    public function destroy(Request $request): JsonResponse
    {
        $request->validate([
            'confirmation' => ['required', 'string', 'in:DELETE'],
            'password' => ['required', 'string'],
        ]);

        /** @var User $user */
        $user = $request->user();

        // Irreversible: re-authenticate with the current password, not just a bearer token.
        if (! Hash::check((string) $request->input('password'), (string) $user->password)) {
            return ApiResponse::error(
                'INVALID_PASSWORD',
                'The password you entered is incorrect.',
                422,
                ['field' => 'password']
            );
        }

        $this->erasureService->eraseAccount($user);

        return ApiResponse::success([
            'erased' => true,
            'message' => 'Your account has been permanently anonymized and all active sessions revoked in compliance with RA 10173.',
        ]);
    }
}
