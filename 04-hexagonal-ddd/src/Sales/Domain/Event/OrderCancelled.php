<?php

namespace App\Sales\Domain\Event;

use App\Sales\Domain\OrderId;

/** Domain event: something important happened in the domain. */
final readonly class OrderCancelled
{
    public function __construct(
        public OrderId $orderId,
        public string $reason,
        public bool $refundNeeded,
    ) {}
}
