<?php

namespace App\EventSourcing;

final class InMemoryEventStore implements EventStore
{
    /** @var array<string, list<StoredEvent>> */
    private array $streams = [];

    /** @var list<StoredEvent> */
    private array $log = [];

    public function __construct(private ?\Closure $clock = null) {}

    public function append(string $streamId, int $expectedVersion, array $events): void
    {
        if (count($this->streams[$streamId] ?? []) !== $expectedVersion) {
            throw new ConcurrencyException($streamId, $expectedVersion);
        }

        foreach ($events as $event) {
            $stored = new StoredEvent(
                $streamId,
                ++$expectedVersion,
                $event,
                $this->clock ? ($this->clock)() : new \DateTimeImmutable(),
            );
            $this->streams[$streamId][] = $stored;
            $this->log[] = $stored;
        }
    }

    public function load(string $streamId, ?\DateTimeImmutable $until = null): array
    {
        return array_values(array_filter(
            $this->streams[$streamId] ?? [],
            fn (StoredEvent $e) => $until === null || $e->recordedAt <= $until,
        ));
    }

    public function all(): iterable
    {
        return $this->log;
    }
}
