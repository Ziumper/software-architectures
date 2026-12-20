<?php

namespace App\Fulfillment;

use Illuminate\Database\ConnectionInterface;

/** The process lasts minutes or days, so its state must survive restarts. */
final class ProcessRepository
{
    public function __construct(private readonly ConnectionInterface $db) {}

    public function find(string $orderId): ?OrderFulfillmentProcess
    {
        $row = $this->db->table('order_fulfillment_processes')->where('order_id', $orderId)->lockForUpdate()->first();

        return $row === null ? null : OrderFulfillmentProcess::fromRow($row);
    }

    public function save(OrderFulfillmentProcess $process): void
    {
        $this->db->table('order_fulfillment_processes')
            ->updateOrInsert(['order_id' => $process->orderId], $process->toRow());
    }

    /** @return iterable<OrderFulfillmentProcess> */
    public function unfinishedStepsOlderThan(\DateTimeImmutable $before): iterable
    {
        $rows = $this->db->table('order_fulfillment_processes')
            ->whereIn('state', ['awaiting_stock', 'awaiting_payment', 'awaiting_shipment'])
            ->where('last_step_at', '<', $before->format('Y-m-d H:i:s'))
            ->lazyById(column: 'order_id');

        foreach ($rows as $row) {
            yield OrderFulfillmentProcess::fromRow($row);
        }
    }
}
