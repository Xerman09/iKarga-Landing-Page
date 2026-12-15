<?php

declare(strict_types=1);

namespace App\Support;

use Illuminate\Contracts\Pagination\CursorPaginator;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\JsonResponse;

class ApiResponse
{
    /**
     * @param  array<string, mixed>  $meta
     * @param  array<string, string>  $headers
     */
    public static function success(
        mixed $data = null,
        array $meta = [],
        int $status = 200,
        array $headers = []
    ): JsonResponse {
        return response()->json([
            'success' => true,
            'data' => $data,
            'meta' => $meta,
            'error' => null,
        ], $status, $headers);
    }

    /**
     * @param  array<string, mixed>  $meta
     */
    public static function created(mixed $data = null, array $meta = []): JsonResponse
    {
        return self::success($data, $meta, 201);
    }

    /**
     * @param  LengthAwarePaginator<int, mixed>|CursorPaginator<int, mixed>  $paginator
     * @param  array<string, mixed>  $extraMeta
     */
    public static function paginated(
        LengthAwarePaginator|CursorPaginator $paginator,
        array $extraMeta = []
    ): JsonResponse {
        if ($paginator instanceof CursorPaginator) {
            $paginationMeta = [
                'pagination' => [
                    'type' => 'cursor',
                    'per_page' => $paginator->perPage(),
                    'next_cursor' => $paginator->nextCursor()?->encode(),
                    'prev_cursor' => $paginator->previousCursor()?->encode(),
                    'has_more' => $paginator->hasMorePages(),
                ],
            ];
        } else {
            $paginationMeta = [
                'pagination' => [
                    'type' => 'offset',
                    'current_page' => $paginator->currentPage(),
                    'per_page' => $paginator->perPage(),
                    'total' => $paginator->total(),
                    'last_page' => $paginator->lastPage(),
                    'has_more' => $paginator->hasMorePages(),
                ],
            ];
        }

        return self::success(
            $paginator->items(),
            array_merge($paginationMeta, $extraMeta),
            200
        );
    }

    /**
     * @param  array<string, mixed>  $details
     * @param  array<string, mixed>  $meta
     * @param  array<string, string>  $headers
     */
    public static function error(
        string $code,
        string $message,
        int $status = 400,
        array $details = [],
        array $meta = [],
        array $headers = []
    ): JsonResponse {
        $error = [
            'code' => $code,
            'message' => $message,
        ];

        if ($details !== []) {
            $error['details'] = $details;
        }

        return response()->json([
            'success' => false,
            'data' => null,
            'meta' => $meta,
            'error' => $error,
        ], $status, $headers);
    }
}
