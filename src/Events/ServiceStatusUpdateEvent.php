<?php namespace Matth\EventStack\System\ServiceStatusUpdates\Events;

use Illuminate\Queue\SerializesModels;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Matth\EventStack\System\ServiceStatusUpdates\DTO\ServiceStatusUpdateDTO;

class ServiceStatusUpdateEvent implements ShouldBroadcastNow
{
    use Dispatchable, SerializesModels;

    public ServiceStatusUpdateDTO $dto;

    public function __construct(ServiceStatusUpdateDTO $dto)
    {
        $this->dto = $dto;
    }

    public function broadcastOn(): array
    {
        return [new PrivateChannel('dashboard')];
    }

    public function broadcastAs()
    {
        return "ServiceStatusUpdateEvent";
    }
}
