<?php

namespace App\Billing\Infrastructure\Persistence;

use App\Billing\Domain\Invoice;
use App\Billing\Domain\InvoiceRepository;

final class EloquentInvoiceRepository implements InvoiceRepository
{
    public function find(string $id): ?Invoice
    {
        $r = InvoiceRecord::query()->find($id);

        return $r === null ? null : new Invoice(
            $r->id, $r->number, $r->order_id, $r->payer_id, $r->amount_in_cents, $r->currency, $r->paid_at,
        );
    }

    public function nextNumber(): string
    {
        $count = InvoiceRecord::query()->whereYear('created_at', now()->year)->count();

        return sprintf('FV/%d/%05d', now()->year, $count + 1);
    }

    public function save(Invoice $invoice): void
    {
        InvoiceRecord::query()->updateOrCreate(['id' => $invoice->id], [
            'number' => $invoice->number,
            'order_id' => $invoice->orderId,   // a plain id, not a foreign key to sales_orders
            'payer_id' => $invoice->payerId,
            'amount_in_cents' => $invoice->amountInCents,
            'currency' => $invoice->currency,
            'paid_at' => $invoice->paidAt(),
        ]);
    }
}
