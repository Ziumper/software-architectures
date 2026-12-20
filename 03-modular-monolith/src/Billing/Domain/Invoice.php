<?php

namespace App\Billing\Domain;

/**
 * Billing has its own model of the same business process.
 * "Customer" here means "who pays", which is a different concept than in Sales.
 */
final class Invoice
{
    public function __construct(
        public readonly string $id,
        public readonly string $number,
        public readonly string $orderId,
        public readonly string $payerId,
        public readonly int $amountInCents,
        public readonly string $currency,
        private ?\DateTimeImmutable $paidAt = null,
    ) {}

    public function markAsPaid(\DateTimeImmutable $when): void
    {
        if ($this->paidAt !== null) {
            throw new \DomainException("Invoice {$this->number} is already paid.");
        }

        $this->paidAt = $when;
    }

    public function isPaid(): bool
    {
        return $this->paidAt !== null;
    }

    public function paidAt(): ?\DateTimeImmutable
    {
        return $this->paidAt;
    }
}
