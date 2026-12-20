<?php

namespace App\Shipping\Event;

/** Event published by the Shipping module. */
final readonly class OrderShipped
{
    public function __construct(
        public string $orderId,
        public string $trackingNumber,
    ) {}
}
