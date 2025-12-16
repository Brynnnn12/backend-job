<?php

use App\Helpers\ApiExceptionHandler;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

test('handler mengubah validation exception menjadi json', function () {
    $request = Request::create('/api/login', 'POST');
    $exception = ValidationException::withMessages(['email' => 'Format salah']);
    $response = ApiExceptionHandler::handle($exception, $request);
    expect($response->getStatusCode())->toBe(422);
    $isiJson = $response->getData(true);
    expect($isiJson['message'])->toBe('Validation Failed');
    expect($isiJson)->toHaveKey('errors');
});

test('handler mengabaikan request bukan api', function () {
    $request = Request::create('/web/home', 'GET');
    $exception = new Exception('Error Server Biasa');
    $result = ApiExceptionHandler::handle($exception, $request);
    expect($result)->toBe(null);
});

test('handler menangani route not found 404', function () {
    $request = Request::create('/api/ngawur', 'GET');
    $exception = new NotFoundHttpException('Route not found');
    $response = ApiExceptionHandler::handle($exception, $request);
    expect($response->getStatusCode())->toBe(404);
    $isiJson = $response->getData(true);
    expect($isiJson['success'])->toBeFalse();
    expect(strtolower($isiJson['message']))->toContain('tidak ditemukan');
});
