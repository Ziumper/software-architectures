<?php

namespace App\Sales\Infrastructure\Persistence;

use App\Sales\Domain\Order;
use App\Sales\Domain\OrderRepository;
use App\Sales\Domain\OrderStatus;

final class EloquentOrderRepository implements OrderRepository
{
    public function find(string $id): ?Order
    {
        $record = OrderRecord::query()->find($id);

        return $record === null ? null : new Order(
            id: $record->id,
            customerId: $record->customer_id,
            currency: $record->currency,
            lines: $record->lines,
            status: OrderStatus::from($record->status),
        );
    }

    public function save(Order $order): void
    {
        OrderRecord::query()->updateOrCreate(['id' => $order->id], [
            'customer_id' => $order->customerId,
            'currency' => $order->currency,
            'lines' => $order->lines,
            'total_in_cents' => $order->totalInCents(),
            'status' => $order->status()->value,
        ]);
    }
}
