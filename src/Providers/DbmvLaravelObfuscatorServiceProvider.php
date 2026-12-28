<?php

namespace DBMV\LaravelObfuscator\Providers;

use Illuminate\Support\ServiceProvider;
use DBMV\LaravelObfuscator\Commands\ObfuscatorCommand;

class DbmvLaravelObfuscatorServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->publishes([
            __DIR__ . '/../Config/dbmv-laravel-obfuscator.php' => config_path('dbmv-laravel-obfuscator.php'),
        ], 'dbmv-configs');

        $this->publishes([
            __DIR__ . '/../Database/migrations/' => database_path('migrations'),
        ], 'dbmv-migrations');

        if ($this->app->runningInConsole()) {
            $this->commands([
                ObfuscatorCommand::class,
            ]);
        }
    }

    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../Config/dbmv-laravel-obfuscator.php', 'dbmv-laravel-obfuscator');
    }
}
