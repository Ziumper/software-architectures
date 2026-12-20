<?php

namespace App\Billing\Application;

use App\Billing\Api\BillingFacade;
use App\Billing\Api\IssueInvoiceRequest;
use App\Sales\Api\Event\OrderPlaced;
use Illuminate\Contracts\Queue\ShouldQueue;

/**
 * Billing reacts to the Sales integration event and issues an invoice.
 * It never looks into the Sales tables: everything it needs is in the event.
 */
final class IssueInvoiceWhenOrderPlaced implements ShouldQueue
{
    public function __construct(private readonly BillingFacade $billing) {}

    public function handle(OrderPlaced $event): void
    {
        $this->billing->issueInvoice(new IssueInvoiceRequest(
            orderId: $event->orderId,
            customerId: $event->customerId,
            amountInCents: $event->totalAmountInCents,
            currency: $event->currency,
        ));
    }
}
