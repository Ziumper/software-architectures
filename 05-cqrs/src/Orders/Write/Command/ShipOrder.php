<?php

namespace App\Orders\Write\Command;

final readonly class ShipOrder
{
    public function __construct(
        public string $orderId,
        public string $trackingNumber,
    ) {}
}
