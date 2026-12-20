<?php

namespace App\Orders\Domain\Event;

use App\EventSourcing\DomainEvent;

final readonly class OrderPlaced implements DomainEvent
{
    public function __construct(
        public string $orderId,
        public string $customerId,
    ) {}

    public function toPayload(): array
    {
        return [
            'orderId' => $this->orderId,
            'customerId' => $this->customerId,
        ];
    }

    public static function fromPayload(array $p): static
    {
        return new static($p['orderId'], $p['customerId']);
    }
}
