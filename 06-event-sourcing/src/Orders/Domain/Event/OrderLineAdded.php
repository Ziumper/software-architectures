<?php

namespace App\Orders\Domain\Event;

use App\EventSourcing\DomainEvent;

final readonly class OrderLineAdded implements DomainEvent
{
    public function __construct(
        public string $orderId,
        public string $sku,
        public int $quantity,
        public int $unitPriceInCents,
    ) {}

    public function toPayload(): array
    {
        return [
            'orderId' => $this->orderId,
            'sku' => $this->sku,
            'quantity' => $this->quantity,
            'unitPriceInCents' => $this->unitPriceInCents,
        ];
    }

    public static function fromPayload(array $p): static
    {
        return new static($p['orderId'], $p['sku'], $p['quantity'], $p['unitPriceInCents']);
    }
}
