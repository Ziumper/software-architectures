<?php

namespace Examples\Anemic;

/**
 * ...but someone forgot it here. A repeated webhook marks the order as paid again,
 * and every service that reacts to "paid" (shipping, e-mails) runs twice.
 */
final class PaymentWebhookService
{
    public function onPaymentConfirmed(AnemicOrder $order): void
    {
        $order->setStatus('paid');
    }
}
