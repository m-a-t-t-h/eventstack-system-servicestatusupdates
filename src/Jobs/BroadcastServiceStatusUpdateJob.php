<?php namespace Matth\EventStack\System\ServiceStatusUpdates\Jobs;

use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Matth\EventStack\Common\Services\RabbitMqLog;
use Matth\EventStack\System\ServiceStatusUpdates\Events\ServiceStatusUpdateEvent;
use Matth\EventStack\System\ServiceStatusUpdates\DTO\ServiceStatusUpdateDTO;

/**
 * Hand off heartbeat processing to a job
 *
 * Invoked through `./artisan eventstack:listen:for-heartbeats`
 */
class BroadcastServiceStatusUpdateJob implements ShouldQueue
{
    use Queueable;

    public ServiceStatusUpdateDTO $dto;
    public string                 $hostname;
    public string                 $timestamp;

    public function __construct(ServiceStatusUpdateDTO $dto)
    {
        $this->dto = $dto;
    }

    public function handle(): void
    {
        // ---- Broadcast to the UI
        //
        event(new ServiceStatusUpdateEvent($this->dto));
    }
}
