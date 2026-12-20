<?php

namespace App\Billing\Application;

use App\Billing\Api\BillingFacade;
use App\Billing\Api\Event\InvoicePaid;
use App\Billing\Api\InvoiceId;
use App\Billing\Api\IssueInvoiceRequest;
use App\Billing\Domain\Invoice;
use App\Billing\Domain\InvoiceRepository;
use Illuminate\Contracts\Events\Dispatcher;
use Illuminate\Support\Str;

/** @internal Implementation of the Billing public API. */
final class BillingService implements BillingFacade
{
    public function __construct(
        private readonly InvoiceRepository $invoices,
        private readonly Dispatcher $events,
    ) {}

    public function issueInvoice(IssueInvoiceRequest $request): InvoiceId
    {
        $invoice = new Invoice(
            id: (string) Str::uuid(),
            number: $this->invoices->nextNumber(),
            orderId: $request->orderId,
            payerId: $request->customerId,
            amountInCents: $request->amountInCents,
            currency: $request->currency,
        );
        $this->invoices->save($invoice);

        return new InvoiceId($invoice->id);
    }

    public function isInvoicePaid(InvoiceId $id): bool
    {
        return $this->invoices->find($id->value)?->isPaid() ?? false;
    }

    /** Called e.g. by a payment provider webhook inside Billing. */
    public function registerPayment(string $invoiceId): void
    {
        $invoice = $this->invoices->find($invoiceId)
            ?? throw new \DomainException("Invoice {$invoiceId} not found.");

        $invoice->markAsPaid(new \DateTimeImmutable());
        $this->invoices->save($invoice);

        $this->events->dispatch(new InvoicePaid($invoice->id, $invoice->orderId));
    }
}
