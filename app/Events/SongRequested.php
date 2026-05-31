<?php

namespace App\Events;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class SongRequested implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $customerName;
    public $songTitle;
    public $singerName;
    public $tableNumber;

    public function __construct($customerName, $songTitle, $singerName = null, $tableNumber = null)
    {
        $this->customerName = $customerName;
        $this->songTitle = $songTitle;
        $this->singerName = $singerName;
        $this->tableNumber = $tableNumber;
    }

    public function broadcastOn()
    {
        return ['song-requested-channel'];
    }

    public function broadcastAs()
    {
        return 'song-requested-event';
    }
}