<?php

namespace App\Sales\Application;

use App\Sales\Application\Port\EventPublisher;
use App\Sales\Application\Port\PaymentGateway;
use App\Sales\Application\Port\TransactionManager;
use App\Sales\Domain\Currency;
use App\Sales\Domain\Money;
use App\Sales\Domain\OrderId;
use App\Sales\Domain\OrderRepository;

/**
 * Use case. It only orchestrates: load the aggregate, call a method on it,
 * save it and publish the events. No business rule lives here.
 */
final class PayForOrderHandler
{
    public function __construct(
        private readonly OrderRepository $orders,
        private readonly PaymentGateway $payments,
        private readonly EventPublisher $events,
        private readonly TransactionManager $transactions,
    ) {}

    public function __invoke(PayForOrder $command): void
    {
        $events = $this->transactions->transactional(function () use ($command): array {
            $order = $this->orders->get(new OrderId($command->orderId));
            $amount = new Money($command->amountInCents, Currency::from($command->currency));

            // The domain decides whether the order can be paid at all (before charging).
            $order->pay($amount);
            $this->payments->charge($order->id(), $amount, $command->paymentToken);
            $this->orders->save($order);

            return $order->releaseEvents();
        });

        $this->events->publish(...$events);
    }
}
