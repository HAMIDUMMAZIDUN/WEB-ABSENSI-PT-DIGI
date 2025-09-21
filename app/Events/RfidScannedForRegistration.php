<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class RfidScannedForRegistration implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $rfidTag;

    public function __construct($rfidTag)
    {
        $this->rfidTag = $rfidTag;
    }

    public function broadcastOn()
    {
        return new Channel('scan-registrasi');
    }

    public function broadcastAs()
    {
        return 'RfidScannedForRegistration';
    }
}