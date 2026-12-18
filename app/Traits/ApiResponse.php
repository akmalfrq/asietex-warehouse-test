<?php

namespace App\Traits;

use Illuminate\Http\JsonResponse;

trait ApiResponse
{
  public function responseSuccess(string $message = 'Success', mixed $data = null, bool $success = true, int $code = 200): JsonResponse
  {
    return response()->json([
      'success' => $success,
      'message'  => $message,
      'data'  => $data,
    ], $code);
  }

  public function responseError(string $message = 'Server error', mixed $data = null, mixed $errors = null, int $code = 500): JsonResponse
  {
    return response()->json([
      'success' => false,
      'message' => $message,
      'error' => $errors,
      'data' => $data,
    ], $code);
  }
}
