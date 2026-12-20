<?php

namespace App\Sales\Application\Port;

interface EventPublisher
{
    public function publish(object ...$events): void;
}
