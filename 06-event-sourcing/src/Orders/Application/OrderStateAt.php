<?php

namespace App\Orders\Application;

use App\Orders\Domain\OrderRepository;

/**
 * "Time travel": the state of an order at any moment in the past.
 * With a classic current-state table this information is simply gone.
 */
final class OrderStateAt
{
    public function __construct(private readonly OrderRepository $orders) {}

    /** @return array{orderId: string, totalInCents: int, paid: bool, at: string} */
    public function __invoke(string $orderId, \DateTimeImmutable $at): array
    {
        $order = $this->orders->get($orderId, until: $at);

        return [
            'orderId' => $orderId,
            'totalInCents' => $order->totalInCents(),
            'paid' => $order->isPaid(),
            'at' => $at->format(DATE_ATOM),
        ];
    }
}
