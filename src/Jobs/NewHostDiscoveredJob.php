<?php namespace Matth\EventStack\System\ServiceStatusUpdates\Jobs;

use Matth\EventStack\Common\Models\Host;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Matth\EventStack\Common\DTO\HeartbeatDTO;
use Matth\EventStack\Common\Services\EventStack;
use Matth\EventStack\Common\Services\RabbitMqLog;
use Matth\EventStack\Common\Services\UsesRabbitMq;
use Matth\EventStack\System\ServiceStatusUpdates\Events\NewHostDiscovered;

class NewHostDiscoveredJob implements ShouldQueue
{
    use Queueable;
    use UsesRabbitMq;

    public string       $hostname;
    public string       $timestamp;
    public HeartbeatDTO $dto;

    public function __construct(string $hostname, string $timestamp, HeartbeatDTO $dto)
    {
        $this->hostname  = $hostname;
        $this->timestamp = $timestamp;
        $this->dto       = $dto;
    }

    public function handle(): void
    {
        try {

            $host = Host::create([
                "hostname"   => $this->hostname,
                "first_seen" => $this->timestamp,
                "last_seen"  => $this->timestamp,
                "load_1m"    => $this->dto->load_1m,
                "load_5m"    => $this->dto->load_5m,
                "load_15m"   => $this->dto->load_15m,
                "uptime_raw" => $this->dto->uptime_raw,
                "uptime_str" => $this->dto->uptime_str,
                "mem_free"   => $this->dto->mem_free,
                "mem_total"  => $this->dto->mem_total,
                "ip_addr"    => $this->dto->ip_addr,
            ]);

            // ---- Dispatch the job for the drone node to update its package list
            //
            RabbitMqLog::text(1, "**** NewHostHeartbeatJob sending report command to [{$this->hostname}]");
            $guid = EventStack::generateGuid();
            self::sendRabbitMqEvent([
                'target'  => $this->hostname,
                'command' => 'report',
                'guid'    => $guid,
                'params'  => [
                    "service" => "aptpackages",
                ],
            ], 'x-eventstack-command-requests', 'sdfsd', ["guid" => $guid, "target" => $this->hostname]);

            // ---- Send the notification to the frontend
            //
            event(new NewHostDiscovered($host));
        }
        catch (\Throwable $e) {
            RabbitMqLog::text(1, "**** NewHostHeartbeatJob ERROR: " . $e->getMessage() . " in " . $e->getFile() . ":" . $e->getLine());

            \Log::debug("ERROR: " . $e->getMessage());
        }
    }
}
