<?php

namespace App\EventSourcing;

final readonly class StoredEvent
{
    public function __construct(
        public string $streamId,
        public int $version,
        public DomainEvent $event,
        public \DateTimeImmutable $recordedAt,
    ) {}
}
