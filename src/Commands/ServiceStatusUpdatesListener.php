<?php namespace Matth\EventStack\System\ServiceStatusUpdates\Commands;

use Matth\EventStack\Common\Services\EventStack;
use Matth\EventStack\Common\Services\UsesRabbitMq;
use Matth\EventStack\Common\Services\ArtisanListener;
use Matth\EventStack\Common\Services\RabbitMq\Stream;
use Matth\EventStack\System\ServiceStatusUpdates\ServiceStatusUpdatesGuids;
use Matth\EventStack\System\ServiceStatusUpdates\DTO\ServiceStatusUpdateDTO;
use Matth\EventStack\System\ServiceStatusUpdates\Jobs\BroadcastServiceStatusUpdateJob;

/**
 * Listen for service-status events on s-eventstack-logs and generate a corresponding BroadcastServiceStatusUpdateJob
 */
class ServiceStatusUpdatesListener extends ArtisanListener
{
    use UsesRabbitMq;

    protected $signature = "eventstack:listen:service-status-updates {--stream=s-eventstack-logs} {--timeout=20}";
    //
    public const SERVICE_GUID = ServiceStatusUpdatesGuids::SERVICE_GUID;
    public string $service_name = "service-status-listener";
    //
    public string $hostname;
    public string $stream;
    public Stream $source;

    public function init()
    {
        $this->hostname       = EventStack::hostname();
        $this->stream         = $this->option("stream");
        $this->listen_timeout = $this->option("timeout");
        $this->source         = new Stream($this->stream);
    }

    protected function onLoopRestart(): bool
    {
        self::printpid("{$this->service_name} running for {$this->listen_timeout}s");

        return FALSE;
    }

    public function onMessage(array $headers, mixed $payload, string $hostname)
    {
        if (is_array($payload) && array_key_exists("event", $payload)) switch ($payload["event"]) {
            case "service-status":
            {
                BroadcastServiceStatusUpdateJob::dispatch(new ServiceStatusUpdateDTO()->populate([
                    "timestamp" => $headers["timestamp_str"],
                    "event"     => "service-status",
                    "drone"     => $payload["payload"]["drone"],
                    "service"   => $payload["payload"]["service"],
                    "status"    => $payload["payload"]["status"],
                ]));
            }
        }
    }
}
