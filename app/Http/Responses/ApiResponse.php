<?php

namespace App\Http\Responses;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\Resources\Json\ResourceCollection;
use Illuminate\Pagination\LengthAwarePaginator;

class ApiResponse
{
    // -------------------------------------------------------------------------
    // Success responses
    // -------------------------------------------------------------------------

    /**
     * 200 — Generic success with an optional data payload.
     */
    public static function success(
        mixed $data = null,
        string $message = 'Success.',
        int $code = 200,
    ): JsonResponse {
        return response()->json(
            self::envelope('success', $code, $message, $data),
            $code,
        );
    }

    /**
     * 201 — Resource created.
     */
    public static function created(
        mixed $data = null,
        string $message = 'Resource created successfully.',
    ): JsonResponse {
        return response()->json(
            self::envelope('success', 201, $message, $data),
            201,
        );
    }

    /**
     * 200 — Paginated collection with meta + links block.
     *
     * Pass either a LengthAwarePaginator or an already-resolved
     * ResourceCollection that wraps one.
     */
    public static function paginated(
        LengthAwarePaginator|ResourceCollection $paginator,
        string $message = 'Data retrieved successfully.',
    ): JsonResponse {
        $raw = $paginator instanceof ResourceCollection
            ? $paginator->resource   // unwrap to the underlying paginator
            : $paginator;

        $items = $paginator instanceof ResourceCollection
            ? $paginator->resolve(request())  // honour the Resource transform
            : $raw->items();

        $body = self::envelope('success', 200, $message, array_values((array) $items));

        $body['meta'] = [
            'current_page' => $raw->currentPage(),
            'last_page'    => $raw->lastPage(),
            'per_page'     => $raw->perPage(),
            'total'        => $raw->total(),
            'from'         => $raw->firstItem(),
            'to'           => $raw->lastItem(),
        ];

        $body['links'] = [
            'first' => $raw->url(1),
            'last'  => $raw->url($raw->lastPage()),
            'prev'  => $raw->previousPageUrl(),
            'next'  => $raw->nextPageUrl(),
        ];

        return response()->json($body, 200);
    }

    // -------------------------------------------------------------------------
    // Error responses
    // -------------------------------------------------------------------------

    /**
     * 400 — Generic bad request.
     */
    public static function badRequest(
        string $message = 'Bad request.',
        mixed $errors = null,
    ): JsonResponse {
        return self::errorResponse(400, $message, $errors);
    }

    /**
     * 401 — Unauthenticated.
     */
    public static function unauthorized(
        string $message = 'Unauthenticated.',
    ): JsonResponse {
        return self::errorResponse(401, $message);
    }

    /**
     * 403 — Forbidden / insufficient permissions.
     */
    public static function forbidden(
        string $message = 'Forbidden.',
    ): JsonResponse {
        return self::errorResponse(403, $message);
    }

    /**
     * 404 — Resource not found.
     */
    public static function notFound(
        string $message = 'Resource not found.',
    ): JsonResponse {
        return self::errorResponse(404, $message);
    }

    /**
     * 422 — Unprocessable / failed business-rule or validation.
     *
     * @param  array<string, string[]>|null  $errors  Field-level validation errors.
     */
    public static function unprocessable(
        string $message = 'Unprocessable request.',
        mixed $errors = null,
    ): JsonResponse {
        return self::errorResponse(422, $message, $errors);
    }

    /**
     * 500 — Unexpected server error.
     *
     * The $detail string is only included when APP_DEBUG is true.
     */
    public static function serverError(
        string $message = 'An unexpected error occurred.',
        ?string $detail = null,
    ): JsonResponse {
        $errors = (config('app.debug') && $detail !== null)
            ? ['debug' => $detail]
            : null;

        return self::errorResponse(500, $message, $errors);
    }

    // -------------------------------------------------------------------------
    // Internal helpers
    // -------------------------------------------------------------------------

    /**
     * Build the standard response envelope.
     *
     * @return array<string, mixed>
     */
    private static function envelope(
        string $status,
        int $code,
        string $message,
        mixed $data,
    ): array {
        return [
            'status'  => $status,
            'code'    => $code,
            'message' => $message,
            'data'    => $data instanceof JsonResource
                ? $data->resolve(request())
                : $data,
            'errors'  => null,
        ];
    }

    /**
     * Build a consistent error envelope and JsonResponse.
     */
    private static function errorResponse(
        int $code,
        string $message,
        mixed $errors = null,
    ): JsonResponse {
        return response()->json([
            'status'  => 'error',
            'code'    => $code,
            'message' => $message,
            'data'    => null,
            'errors'  => $errors,
        ], $code);
    }
}
