<?php

namespace App\Orders\Domain\Event;

use App\EventSourcing\DomainEvent;

final readonly class DiscountApplied implements DomainEvent
{
    public function __construct(
        public string $orderId,
        public string $code,
        public int $percent,
    ) {}

    public function toPayload(): array
    {
        return [
            'orderId' => $this->orderId,
            'code' => $this->code,
            'percent' => $this->percent,
        ];
    }

    public static function fromPayload(array $p): static
    {
        return new static($p['orderId'], $p['code'], $p['percent']);
    }
}
