<?php

namespace App\Sales\Infrastructure\Payment;

use App\Sales\Application\Port\PaymentGateway;
use App\Sales\Domain\Money;
use App\Sales\Domain\OrderId;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

/**
 * Stand-in for a real provider adapter (e.g. a Stripe or PayU HTTP client).
 * Replacing it does not touch the domain or the use case.
 */
final class FakePaymentGateway implements PaymentGateway
{
    public function charge(OrderId $orderId, Money $amount, string $paymentToken): string
    {
        if ($paymentToken === 'declined') {
            throw new \RuntimeException('Payment declined by the provider.');
        }

        $transactionId = 'tx_'.Str::random(12);
        Log::info("Charged {$amount} for order {$orderId->value}", ['tx' => $transactionId]);

        return $transactionId;
    }
}
