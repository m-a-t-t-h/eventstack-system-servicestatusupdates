<?php namespace Matth\EventStack\System\ServiceStatusUpdates\Events;

use Illuminate\Queue\SerializesModels;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Matth\EventStack\System\ServiceStatusUpdates\ServiceStatusUpdatesGuids;
use Matth\EventStack\System\ServiceStatusUpdates\DTO\ServiceStatusUpdateDTO;

class ServiceStatusUpdateEvent implements ShouldBroadcastNow
{
    use Dispatchable, SerializesModels;

    public ServiceStatusUpdateDTO $dto;
    public array                  $headers;
    public string                 $hostname;

    public function __construct(ServiceStatusUpdateDTO $dto, array $headers)
    {
        $this->dto      = $dto;
        $this->headers  = $headers;
        $this->hostname = $this->headers["hostname"];
    }

    public function broadcastOn(): array
    {
        return [new PrivateChannel('dashboard')];
    }

    public function broadcastAs()
    {
        return "ServiceStatusUpdateEvent";
    }

    public function broadcastWith(): array
    {
        return [
            "payload"  => $this->dto,
            "hostname" => $this->hostname,
            "headers"  => $this->headers,
            "job_guid" => ServiceStatusUpdatesGuids::SERVICE_GUID,
        ];
    }
}
