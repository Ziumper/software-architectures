<?php

namespace App\Billing\Domain;

interface InvoiceRepository
{
    public function find(string $id): ?Invoice;

    public function nextNumber(): string;

    public function save(Invoice $invoice): void;
}
