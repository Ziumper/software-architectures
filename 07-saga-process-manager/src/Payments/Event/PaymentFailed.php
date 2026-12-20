<?php

namespace App\Payments\Event;

/** Event published by the Payments module. */
final readonly class PaymentFailed
{
    public function __construct(
        public string $orderId,
        public string $reason,
    ) {}
}
