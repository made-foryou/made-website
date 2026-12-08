<?php

use App\Contact\Exceptions\ContactMessageNotSent;
use App\Http\Responses\ContactFormResponse;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        // Reported as usual; the visitor goes back to the form with the message, to try again or mail directly.
        $exceptions->render(fn (ContactMessageNotSent $exception, Request $request) => ContactFormResponse::problem(
            $request,
            (string) __('site.contact_form.failed'),
        ));
    })->create();
