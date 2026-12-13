<?php

namespace App\Providers;

use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Vite;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\QueryException;
use Modules\Setting\Entities\Application;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
       $this->loadHelpers();
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {

        // From config: env() is empty once the config is cached
        if (filter_var(config('app.https'), FILTER_VALIDATE_BOOLEAN)) {
            $this->app['request']->server->set('HTTPS', true);
            URL::forceScheme('https');
        }

        // A new, empty database has no settings yet (e.g. while running the first migrate)
        try {
            $timezone = Application::value('timezone');
        } catch (QueryException $e) {
            $timezone = null;
        }
        date_default_timezone_set($timezone ?: config('app.timezone'));

        Blueprint::macro('updateCreatedBy', function () {
            $this->foreignId('created_by')->nullable();
            $this->foreignId('updated_by')->nullable();
        });


        // The site is served by the root index.php, so files in public/ are under /public/...
        Vite::createAssetPathsUsing(fn (string $path, ?bool $secure = null) => asset('public/' . $path, $secure));

        Paginator::useTailwind();
        Schema::defaultStringLength(191);
    }

    protected function loadHelpers(){
        foreach (glob(__DIR__.'/../Helpers/*.php') as $filename) {
            require_once $filename;
        }
    }
}
