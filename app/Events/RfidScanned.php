<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class RfidScanned implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public string $karyawan_id;
    public string $action;

    public function __construct(string $karyawan_id, string $action)
    {
        $this->karyawan_id = $karyawan_id;
        $this->action = $action;
    }

    public function broadcastOn(): array
    {
        return [
            new Channel('scan-kehadiran'),
        ];
    }

    public function broadcastAs(): string
    {
        return 'RfidScanned';
    }
}
