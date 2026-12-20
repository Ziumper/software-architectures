<?php

namespace App\Billing\Api;

final readonly class InvoiceId
{
    public function __construct(public string $value) {}
}
