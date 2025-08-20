<?php
namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;

class AntrianSelesai implements ShouldBroadcast
{
    public $loket_id;

    public function __construct($loket_id)
    {
        $this->loket_id = $loket_id;
    }

    public function broadcastOn()
    {
        return new Channel('antrian-channel');
    }

    public function broadcastAs()
    {
        return 'antrian-selesai';
    }
}

