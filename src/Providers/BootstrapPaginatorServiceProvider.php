<?php

namespace Seblhaire\BootstrapPaginator\Providers;

use Illuminate\Support\ServiceProvider;

use Seblhaire\BootstrapPaginator\Services\BootstrapPaginatorService;
use Seblhaire\BootstrapPaginator\Contracts\BootstrapPaginatorContract;

final class BootstrapPaginatorServiceProvider extends ServiceProvider {

    protected $defer = true;

    /**
     * Bootstrap the application services.
     *
     * @return void
     */
    public function boot() {
        $this->publishes([
            __DIR__ . '/../../config/' => config_path('bootstrappaginator.php')
        ]);
    }

    /**
     * Register the application services.
     *
     * @return void
     */
    public function register() {
        $this->mergeConfigFrom(
                __DIR__ . '/../../config/bootstrappaginator.php', 'bootstrappaginator'
        );
        $this->app->singleton('BootstrapPaginatorService', function ($app) {
            return new BootstrapPaginatorService();
        });
    }

    public function provides() {
        return [BootstrapPaginatorContract::class];
    }
}
