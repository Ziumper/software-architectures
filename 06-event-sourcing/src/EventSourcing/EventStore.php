<?php

namespace App\EventSourcing;

interface EventStore
{
    /**
     * Appends events to a stream. Fails if someone else wrote to it since we read it.
     *
     * @param list<DomainEvent> $events
     * @throws ConcurrencyException
     */
    public function append(string $streamId, int $expectedVersion, array $events): void;

    /** @return list<StoredEvent> */
    public function load(string $streamId, ?\DateTimeImmutable $until = null): array;

    /** @return iterable<StoredEvent> all events of all streams, in order (for projections) */
    public function all(): iterable;
}
