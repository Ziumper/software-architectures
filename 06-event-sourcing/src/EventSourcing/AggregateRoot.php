<?php

namespace App\EventSourcing;

/**
 * Base class for event-sourced aggregates.
 * Business methods call recordThat(); state changes only in apply<EventName>().
 */
abstract class AggregateRoot
{
    private int $version = 0;

    /** @var list<DomainEvent> */
    private array $recorded = [];

    abstract public function aggregateId(): string;

    /** @param iterable<DomainEvent> $history */
    public static function reconstituteFrom(iterable $history): static
    {
        $aggregate = new static();
        foreach ($history as $event) {
            $aggregate->apply($event);
            $aggregate->version++;
        }

        return $aggregate;
    }

    protected function recordThat(DomainEvent $event): void
    {
        $this->apply($event);
        $this->recorded[] = $event;
    }

    private function apply(DomainEvent $event): void
    {
        $method = 'apply'.(new \ReflectionClass($event))->getShortName();
        $this->{$method}($event);
    }

    /** @return list<DomainEvent> */
    public function releaseEvents(): array
    {
        [$events, $this->recorded] = [$this->recorded, []];
        $this->version += count($events);

        return $events;
    }

    /** Version of the stream the aggregate was loaded from (before new events). */
    public function version(): int
    {
        return $this->version;
    }

    final protected function __construct() {}
}
