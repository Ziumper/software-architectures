<?php

namespace App\Billing\Infrastructure\Http;

use App\Billing\Application\BillingService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

final class PaymentWebhookController
{
    public function __invoke(Request $request, BillingService $billing): Response
    {
        // Signature verification of the payment provider omitted for brevity.
        $billing->registerPayment($request->string('invoiceId')->toString());

        return response()->noContent();
    }
}
