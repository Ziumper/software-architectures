<?php

namespace App\Orders\Projection;

use App\EventSourcing\StoredEvent;

interface Projector
{
    public function project(StoredEvent $stored): void;

    /** Removes the read model before a full replay. */
    public function reset(): void;
}
