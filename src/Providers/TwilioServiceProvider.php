<?php

declare(strict_types=1);

namespace Twilio\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Twilio\Http\Middleware\AuditTwilioRequest;
use Twilio\Http\Middleware\ValidateTwilioSignature;
use Twilio\Interfaces\TwilioClientInterface;
use Twilio\Services\TwilioClient;

/**
 * Fournisseur de services du package Twilio.
 *
 * Enregistre le client Twilio, les middlewares webhook et charge
 * la configuration, les routes et les migrations du package.
 */
class TwilioServiceProvider extends ServiceProvider
{
    public const VERSION = '1.0.0';

    public function register(): void
    {
        $this->mergeConfigFrom($this->packagePath('config/twilio.php'), 'twilio');

        $this->app->singleton(TwilioClientInterface::class, TwilioClient::class);
    }

    public function boot(): void
    {
        $this->loadMigrationsFrom($this->packagePath('database/migrations'));

        Route::aliasMiddleware('twilio.signature', ValidateTwilioSignature::class);
        Route::aliasMiddleware('twilio.audit', AuditTwilioRequest::class);

        $this->registerRoutes();
        $this->registerPublishing();
    }

    private function registerRoutes(): void
    {
        if ((bool) config('twilio.routes.webhooks.enabled', true)) {
            Route::middleware((array) config('twilio.routes.webhooks.middleware', ['twilio.audit', 'twilio.signature']))
                ->prefix((string) config('twilio.routes.webhooks.prefix', 'twilio'))
                ->name('twilio.')
                ->group($this->packagePath('routes/webhooks.php'));
        }

        if ((bool) config('twilio.routes.api.enabled', true)) {
            Route::middleware((array) config('twilio.routes.api.middleware', ['api']))
                ->prefix((string) config('twilio.routes.api.prefix', 'api'))
                ->group($this->packagePath('routes/api.php'));
        }

        // Désactivé par défaut : les routes web rendent les vues « apps.twilio.* »
        // qui doivent être fournies par l'application hôte.
        if ((bool) config('twilio.routes.web.enabled', false)) {
            $this->loadRoutesFrom($this->packagePath('routes/web.php'));
        }
    }

    private function registerPublishing(): void
    {
        if (! $this->app->runningInConsole()) {
            return;
        }

        $this->publishes([
            $this->packagePath('config/twilio.php') => config_path('twilio.php'),
        ], 'twilio-config');

        $this->publishes([
            $this->packagePath('database/migrations') => database_path('migrations'),
        ], 'twilio-migrations');

        $this->publishes([
            $this->packagePath('lang') => $this->app->langPath(),
        ], 'twilio-lang');
    }

    private function packagePath(string $path): string
    {
        return dirname(__DIR__, 2).DIRECTORY_SEPARATOR.$path;
    }
}
