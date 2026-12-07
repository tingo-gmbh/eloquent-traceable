<?php

namespace Tingo\Traceable;

use Illuminate\Support\ServiceProvider;

class TraceableServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/traceable.php', 'traceable');
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot(): void
    {
        if ($this->app->runningInConsole()) {

            // publish config file.
            $this->publishes([
                __DIR__ . '/../config/traceable.php' => config_path('traceable.php'),
            ], 'config');

            // Publish migrations (fresh install: the full schema in one file)
            $this->publishes([
                __DIR__ . '/../database/migrations/2023_01_09_080439_create_traces_table.php' => database_path('migrations/2023_01_09_080439_create_traces_table.php'),
            ], 'migrations');

            // Publish upgrade migrations (existing installs created before v1.1.1)
            $this->publishes([
                __DIR__ . '/../database/migrations/2026_12_03_000000_add_data_to_traces_table.php' => database_path('migrations/2026_12_03_000000_add_data_to_traces_table.php'),
                __DIR__ . '/../database/migrations/2026_12_07_000000_add_traceable_index_to_traces_table.php' => database_path('migrations/2026_12_07_000000_add_traceable_index_to_traces_table.php'),
            ], 'migrations-upgrade');
        }
    }
}