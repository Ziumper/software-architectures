<?php

namespace App\Orders\Domain\Event;

use App\EventSourcing\DomainEvent;

final readonly class OrderPaid implements DomainEvent
{
    public function __construct(
        public string $orderId,
        public int $amountInCents,
    ) {}

    public function toPayload(): array
    {
        return [
            'orderId' => $this->orderId,
            'amountInCents' => $this->amountInCents,
        ];
    }

    public static function fromPayload(array $p): static
    {
        return new static($p['orderId'], $p['amountInCents']);
    }
}
