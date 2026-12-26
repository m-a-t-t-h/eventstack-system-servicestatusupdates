<?php namespace Matth\EventStack\System\ServiceStatusUpdates\DTO;

use Matth\EventStack\Common\DTO\BaseDTO;

class ServiceStatusUpdateDTO extends BaseDTO
{
    public string $timestamp;
    public string $event;
    public string $drone;
    public string $service;
    public string $status;
}
