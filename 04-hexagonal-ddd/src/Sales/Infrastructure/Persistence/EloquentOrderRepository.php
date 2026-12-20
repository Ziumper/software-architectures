<?php

namespace App\Sales\Infrastructure\Persistence;

use App\Sales\Domain\Currency;
use App\Sales\Domain\Exception\OrderNotFoundException;
use App\Sales\Domain\Money;
use App\Sales\Domain\Order;
use App\Sales\Domain\OrderId;
use App\Sales\Domain\OrderLine;
use App\Sales\Domain\OrderRepository;
use App\Sales\Domain\OrderStatus;

/** Driven adapter: implements the domain port with Eloquent and maps both ways. */
final class EloquentOrderRepository implements OrderRepository
{
    public function get(OrderId $id): Order
    {
        $record = OrderRecord::query()->find($id->value)
            ?? throw new OrderNotFoundException($id);

        $currency = Currency::from($record->currency);

        return Order::reconstitute(
            id: $id,
            customerId: $record->customer_id,
            lines: array_map(
                fn (array $l) => new OrderLine($l['sku'], $l['quantity'], new Money($l['unit_price_in_cents'], $currency)),
                $record->lines,
            ),
            status: OrderStatus::from($record->status),
        );
    }

    public function save(Order $order): void
    {
        OrderRecord::query()->updateOrCreate(['id' => $order->id()->value], [
            'customer_id' => $order->customerId(),
            'currency' => $order->total()->currency->value,
            'total_in_cents' => $order->total()->amountInCents,
            'status' => $order->status()->value,
            'lines' => array_map(fn (OrderLine $l) => [
                'sku' => $l->sku,
                'quantity' => $l->quantity,
                'unit_price_in_cents' => $l->unitPrice->amountInCents,
            ], $order->lines()),
        ]);
    }
}
