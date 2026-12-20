<?php

namespace App\EventSourcing;

/**
 * Maps event classes to stable names stored in the database, so classes can be renamed.
 * This is also the place for upcasting old event versions.
 */
final class EventSerializer
{
    /** @param array<string, class-string<DomainEvent>> $map name => class */
    public function __construct(private readonly array $map) {}

    /** @return array{string, string} [name, json payload] */
    public function serialize(DomainEvent $event): array
    {
        $name = array_search($event::class, $this->map, true)
            ?: throw new \LogicException('Unmapped event '.$event::class);

        return [$name, json_encode($event->toPayload(), JSON_THROW_ON_ERROR)];
    }

    public function deserialize(string $name, string $payload): DomainEvent
    {
        $class = $this->map[$name] ?? throw new \LogicException("Unknown event {$name}");
        $data = json_decode($payload, true, flags: JSON_THROW_ON_ERROR);

        // Upcasting example: v1 of DiscountApplied had no "code".
        if ($name === 'order.discount_applied' && !isset($data['code'])) {
            $data['code'] = 'LEGACY';
        }

        return $class::fromPayload($data);
    }
}
