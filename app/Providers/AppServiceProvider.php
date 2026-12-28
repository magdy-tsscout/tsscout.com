<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use App\Http\Middleware\AdminMiddleware;
use Illuminate\Support\Facades\View;
use App\Models\Page;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
        // Register the middleware manually
        $this->app['router']->aliasMiddleware('admin', AdminMiddleware::class);

        // Contact form: 1 message per minute per IP, shared by the web and API routes
        RateLimiter::for('contact-us', function (Request $request) {
            return Limit::perMinute(1)
                ->by($request->ip())
                ->response(fn (Request $request, array $headers) => response()->json([
                    'success' => false,
                    'message' => 'You can only send one message per minute. Please try again shortly.',
                ], 429, $headers));
        });

        // This will share $pages variable with all views that include the header
             View::composer('header', function ($view) {
             $view->with('pages', Page::all());
         });
        
    }
}
