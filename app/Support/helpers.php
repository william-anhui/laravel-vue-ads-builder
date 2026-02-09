<?php

use Illuminate\Http\JsonResponse;

if (! function_exists('api_res')) {
    /**
     * @param mixed $data
     */
    function api_res(bool $success, string $message = 'ok', $data = null, int $status = 200): JsonResponse
    {
        return response()->json([
            'success' => $success,
            'message' => $message,
            'data' => $data ?? [],
        ], $status);
    }
}
