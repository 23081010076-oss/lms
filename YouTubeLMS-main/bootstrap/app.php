<?php

use App\Http\Middleware\RoleMiddleware;
use App\Http\Middleware\HandleLargeUploads;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {

        $middleware->alias([
            'role' => RoleMiddleware::class,
            'large.upload' => HandleLargeUploads::class
        ]);

        // Disable ValidatePostSize middleware for course routes
        $middleware->web(remove: [
            \Illuminate\Http\Middleware\ValidatePostSize::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->render(function (\Illuminate\Http\Exceptions\PostTooLargeException $e, $request) {
            if ($request->is('admin/course*')) {
                return redirect()->back()
                    ->withErrors(['error' => 'File size too large. Maximum allowed size is 1GB. Please use YouTube URL for larger videos.'])
                    ->withInput();
            }
            return response()->view('errors.413', [], 413);
        });
    })->create();
