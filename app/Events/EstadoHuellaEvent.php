<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;

class EstadoHuellaEvent implements ShouldBroadcast
{
    public $estado;

    public function __construct($estado)
    {
        $this->estado = $estado;
    }

    public function broadcastOn()
    {
        return new Channel('huellas-channel');
    }
}
