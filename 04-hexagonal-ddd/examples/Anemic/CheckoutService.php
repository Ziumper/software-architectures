<?php

namespace Examples\Anemic;

/** The rule "only a new order can be paid" exists here... */
final class CheckoutService
{
    public function pay(AnemicOrder $order, int $amountInCents): void
    {
        if ($order->getStatus() !== 'new' || $amountInCents !== $order->getTotalInCents()) {
            throw new \DomainException('Cannot pay.');
        }

        $order->setStatus('paid');
    }
}
