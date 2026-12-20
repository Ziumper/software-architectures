<?php

namespace App\Payments\Event;

/** Event published by the Payments module. */
final readonly class PaymentCaptured
{
    public function __construct(
        public string $orderId,
        public string $paymentId,
    ) {}
}
