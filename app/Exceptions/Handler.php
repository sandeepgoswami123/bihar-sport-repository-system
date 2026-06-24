<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Throwable;

class Handler extends ExceptionHandler
{
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    public function register(): void
    {
        $this->reportable(function (Throwable $e) {
            //
        });
    }

    public function render($request, Throwable $exception)
    {
        if ($exception instanceof HttpException && $exception->getStatusCode() === 403) {
            if ($request->expectsJson()) {
                return response()->json([
                    'error' => 'Permission Denied',
                    'message' => $exception->getMessage() ?: 'You do not have access to this action.'
                ], 403);
            }

            return response()->view('errors.403', [
                'message' => $exception->getMessage() ?: 'You do not have access to this action.'
            ], 403);
        }

        return parent::render($request, $exception);
    }
}