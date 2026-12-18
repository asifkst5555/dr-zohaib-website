<?php

use App\Http\Middleware\EnsureUserIsAdmin;
use App\Models\Redirect;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias(['admin' => EnsureUserIsAdmin::class]);
        $middleware->redirectGuestsTo(fn () => route('login'));
        $middleware->redirectUsersTo(fn () => route('admin.dashboard'));
        $middleware->web(append: [\App\Http\Middleware\SecurityHeaders::class]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        // Before showing a 404, check whether the URL moved (slug changed) and 301 to the new address.
        $exceptions->render(function (NotFoundHttpException $e, Request $request) {
            if (! $request->isMethod('GET') && ! $request->isMethod('HEAD')) {
                return null;
            }
            try {
                $redirect = Redirect::where('from_path', Redirect::normalize($request->getPathInfo()))->first();
            } catch (\Throwable) {
                return null; // database unavailable: fall through to the normal 404
            }
            if (! $redirect) {
                return null;
            }
            $redirect->increment('hits', 1, ['last_hit_at' => now()]);
            $query = $request->getQueryString();

            return redirect($redirect->to_path.($query ? '?'.$query : ''), $redirect->status_code);
        });
    })->create();
