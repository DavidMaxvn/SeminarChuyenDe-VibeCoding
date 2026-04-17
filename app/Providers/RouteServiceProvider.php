<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * The path to the "home" route for your application.
     *
     * This is used by Laravel authentication to redirect users after login.
     *
     * @var string
     */
    public const HOME = '/home';

    /**
     * The controller namespace for the application.
     *
     * When present, controller route declarations will automatically be prefixed with this namespace.
     *
     * @var string|null
     */
    // protected $namespace = 'App\\Http\\Controllers';

    /**
     * Define your route model bindings, pattern filters, etc.
     *
     * @return void
     */
    public function boot()
    {
        $this->configureRateLimiting();

        $this->routes(function () {
            Route::prefix('api')
                ->middleware('api')
                ->namespace($this->namespace)
                ->group(base_path('routes/api.php'));

            Route::prefix('vibe/stage-01/admin')
                ->name('vibe.stage01.admin.')
                ->middleware('web')
                ->namespace($this->namespace)
                ->group(base_path('routes/vibe_stage_01_admin.php'));

            Route::prefix('vibe/stage-02/admin')
                ->name('vibe.stage02.admin.')
                ->middleware('web')
                ->namespace($this->namespace)
                ->group(base_path('routes/vibe_stage_02_admin.php'));

            Route::prefix('vibe/stage-03/storefront')
                ->name('vibe.stage03.storefront.')
                ->middleware('web')
                ->namespace($this->namespace)
                ->group(base_path('routes/vibe_stage_03_storefront.php'));

            Route::prefix('vibe/stage-04/account')
                ->name('vibe.stage04.account.')
                ->middleware('web')
                ->namespace($this->namespace)
                ->group(base_path('routes/vibe_stage_04_account.php'));

            Route::middleware('web')
                ->name('web.')
                ->namespace($this->namespace)
                ->group(base_path('routes/web.php'));

            Route::prefix('admin')
                ->name('admin.')
                ->middleware('web')
                ->namespace($this->namespace)
                ->group(base_path('routes/admin.php'));
        });
    }

    /**
     * Configure the rate limiters for the application.
     *
     * @return void
     */
    protected function configureRateLimiting()
    {
        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(60)->by($request->user()?->id ?: $request->ip());
        });
    }
}
