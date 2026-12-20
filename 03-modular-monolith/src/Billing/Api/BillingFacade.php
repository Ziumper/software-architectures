<?php

namespace App\Billing\Api;

/** Public API of the Billing module, used by other modules. */
interface BillingFacade
{
    public function issueInvoice(IssueInvoiceRequest $request): InvoiceId;

    public function isInvoicePaid(InvoiceId $id): bool;
}
