<?php

namespace App\Payments\Command;

/** Command handled by the Payments module. */
final readonly class RefundPayment
{
    public function __construct(
        public string $orderId,
        public string $paymentId,
    ) {}
}
