<?php

namespace App\Helpers;

use Illuminate\Http\Request;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\QueryException;
use Throwable;

class ApiExceptionHandler
{
    public static function handle(Throwable $e, Request $request)
    {
        if (!$request->is('api/*') && !$request->wantsJson()) {
            return null;
        }

        if ($e instanceof ValidationException) {
            return ApiResponse::error('Validation Failed', 422, $e->errors());
        }

        if ($e instanceof AuthenticationException) {
            return ApiResponse::error('Unauthenticated. Silakan login terlebih dahulu.', 401);
        }

        if ($e instanceof AuthorizationException) {
            $message = $e->getMessage() ?: 'Forbidden. Anda tidak memiliki akses.';
            return ApiResponse::error($message, 403);
        }

        if ($e instanceof ModelNotFoundException) {
            return ApiResponse::error('Data tidak ditemukan.', 404);
        }

        if ($e instanceof NotFoundHttpException) {
            return ApiResponse::error('Endpoint/URL tidak ditemukan. Cek method atau path URL Anda.', 404);
        }

        if ($e instanceof MethodNotAllowedHttpException) {
            return ApiResponse::error('Method HTTP tidak valid. Cek POST/GET/PUT/DELETE.', 405);
        }

        if ($e instanceof QueryException) {
            $message = config('app.debug') ? $e->getMessage() : 'Terjadi kesalahan pada Database.';
            return ApiResponse::error($message, 500);
        }

        $statusCode = 500;

        if ($e instanceof HttpExceptionInterface) {
            $statusCode = $e->getStatusCode();
        }

        $message = config('app.debug') ? $e->getMessage() : 'Internal Server Error.';

        return ApiResponse::error($message, $statusCode);
    }
}
