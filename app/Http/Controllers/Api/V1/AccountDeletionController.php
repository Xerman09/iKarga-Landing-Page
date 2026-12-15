<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\AccountErasureService;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AccountDeletionController extends Controller
{
    public function __construct(
        private readonly AccountErasureService $erasureService
    ) {}

    public function destroy(Request $request): JsonResponse
    {
        $request->validate([
            'confirmation' => ['required', 'string', 'in:DELETE'],
        ]);

        /** @var User $user */
        $user = $request->user();
        $this->erasureService->eraseAccount($user);

        return ApiResponse::success([
            'erased' => true,
            'message' => 'Your account has been permanently anonymized and all active sessions revoked in compliance with RA 10173.',
        ]);
    }
}
