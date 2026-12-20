<?php

namespace App\EventSourcing;

/** Every event can be turned into an array and back; the store keeps only plain data. */
interface DomainEvent
{
    /** @return array<string, mixed> */
    public function toPayload(): array;

    /** @param array<string, mixed> $payload */
    public static function fromPayload(array $payload): static;
}
