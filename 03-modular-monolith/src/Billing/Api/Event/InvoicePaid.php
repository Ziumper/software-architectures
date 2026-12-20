<?php

namespace App\Billing\Api\Event;

/** Integration event published by Billing. */
final readonly class InvoicePaid
{
    public function __construct(
        public string $invoiceId,
        public string $orderId,
    ) {}
}
