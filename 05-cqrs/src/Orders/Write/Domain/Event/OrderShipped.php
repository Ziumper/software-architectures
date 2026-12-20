<?php

namespace App\Orders\Write\Domain\Event;

final readonly class OrderShipped
{
    public function __construct(
        public string $orderId,
        public string $trackingNumber,
        public \DateTimeImmutable $shippedAt,
    ) {}
}
