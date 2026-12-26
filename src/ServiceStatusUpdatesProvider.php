<?php namespace Matth\EventStack\System\ServiceStatusUpdates;

use Illuminate\Support\ServiceProvider;
use Matth\EventStack\System\ServiceStatusUpdates\Commands\ListenServiceStatusUpdates;

class ServiceStatusUpdatesProvider extends ServiceProvider
{
    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->commands([
                ListenServiceStatusUpdates::class,
            ]);
        }
    }
}
