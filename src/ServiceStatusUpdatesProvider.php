<?php namespace Matth\EventStack\System\ServiceStatusUpdates;

use Illuminate\Support\ServiceProvider;
use Matth\EventStack\System\ServiceStatusUpdates\Commands\ServiceStatusUpdatesListener;

class ServiceStatusUpdatesProvider extends ServiceProvider
{
    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->commands([
                ServiceStatusUpdatesListener::class,
            ]);
        }
    }
}
