<?php

namespace App\Providers;

use App\Services\Auth\Channels\InternalLoginChannel;
use App\Services\Auth\LoginChannelRegistry;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Canais de login registrados (ordem irrelevante).
     *
     * @var list<class-string<\App\Contracts\Auth\LoginChannelInterface>>
     */
    private const LOGIN_CHANNELS = [
        InternalLoginChannel::class,
    ];

    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(LoginChannelRegistry::class, function ($app) {
            $instances = array_map(
                static fn (string $class) => $app->make($class),
                self::LOGIN_CHANNELS,
            );

            return new LoginChannelRegistry($instances);
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
