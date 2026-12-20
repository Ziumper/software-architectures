<?php

namespace App\Orders\Projection;

use App\EventSourcing\StoredEvent;

final class ProjectionRunner
{
    /** @param iterable<Projector> $projectors */
    public function __construct(private readonly iterable $projectors) {}

    public function project(StoredEvent $stored): void
    {
        foreach ($this->projectors as $projector) {
            $projector->project($stored);
        }
    }

    /** @param iterable<StoredEvent> $allEvents */
    public function replay(iterable $allEvents): int
    {
        foreach ($this->projectors as $projector) {
            $projector->reset();
        }

        $count = 0;
        foreach ($allEvents as $stored) {
            $this->project($stored);
            $count++;
        }

        return $count;
    }
}
