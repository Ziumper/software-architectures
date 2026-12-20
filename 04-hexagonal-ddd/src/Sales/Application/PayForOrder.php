<?php

namespace App\Sales\Application;

final readonly class PayForOrder
{
    public function __construct(
        public string $orderId,
        public int $amountInCents,
        public string $currency,
        public string $paymentToken,
    ) {}
}
