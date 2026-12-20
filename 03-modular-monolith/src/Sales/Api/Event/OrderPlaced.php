<?php

namespace App\Sales\Api\Event;

/**
 * Integration event published by Sales. It carries simple types, not domain objects,
 * because it is a contract between modules, not a part of the Sales model.
 */
final readonly class OrderPlaced
{
    public function __construct(
        public string $orderId,
        public string $customerId,
        public int $totalAmountInCents,
        public string $currency,
    ) {}
}
