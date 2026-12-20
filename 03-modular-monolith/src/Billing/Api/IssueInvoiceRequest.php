<?php

namespace App\Billing\Api;

final readonly class IssueInvoiceRequest
{
    public function __construct(
        public string $orderId,
        public string $customerId,
        public int $amountInCents,
        public string $currency,
    ) {}
}
