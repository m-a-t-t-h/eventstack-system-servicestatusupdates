<?php namespace Matth\EventStack\System\ServiceStatusUpdates\Jobs;

use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Matth\EventStack\System\ServiceStatusUpdates\DTO\ServiceStatusUpdateDTO;
use Matth\EventStack\System\ServiceStatusUpdates\Events\ServiceStatusUpdateEvent;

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
    public array                  $headers;

    public function __construct(array $headers, ServiceStatusUpdateDTO $dto)
    {
        $this->headers = $headers;
        $this->dto     = $dto;
    }

    public function handle(): void
    {
        // ---- Broadcast to the UI
        //
        event(new ServiceStatusUpdateEvent($this->dto, $this->headers));
    }
}
