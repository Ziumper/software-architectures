<?php

namespace App\Orders\Write\Domain\Event;

final readonly class OrderPlaced
{
    /** @param list<array{sku: string, quantity: int, unitPriceInCents: int}> $lines */
    public function __construct(
        public string $orderId,
        public string $customerId,
        public array $lines,
        public \DateTimeImmutable $placedAt,
    ) {}
}
