<?php

namespace App\Orders\Read\Projection;

use App\Orders\Write\Domain\Event\OrderPlaced;
use App\Orders\Write\Domain\Event\OrderShipped;
use Illuminate\Database\ConnectionInterface;

/**
 * Keeps the denormalized read model up to date.
 * Add `implements ShouldQueue` to make it asynchronous (eventual consistency).
 */
final class OrderSummaryProjector
{
    public function __construct(private readonly ConnectionInterface $db) {}

    public function onOrderPlaced(OrderPlaced $event): void
    {
        $total = array_sum(array_map(fn (array $l) => $l['quantity'] * $l['unitPriceInCents'], $event->lines));

        $this->db->table('order_summaries')->updateOrInsert(['order_id' => $event->orderId], [
            'customer_id' => $event->customerId,
            // Data from another source can be copied in once, so reads need no joins.
            'customer_name' => $this->db->table('customers')->where('id', $event->customerId)->value('name'),
            'items_count' => array_sum(array_column($event->lines, 'quantity')),
            'total_in_cents' => $total,
            'status' => 'placed',
            'status_label' => 'Przyjęte',
            'tracking_number' => null,
            'placed_at' => $event->placedAt->format('Y-m-d H:i:s'),
        ]);
    }

    public function onOrderShipped(OrderShipped $event): void
    {
        $this->db->table('order_summaries')->where('order_id', $event->orderId)->update([
            'status' => 'shipped',
            'status_label' => 'Wysłane',
            'tracking_number' => $event->trackingNumber,
        ]);
    }

    /** @return array<class-string, string> */
    public static function subscriptions(): array
    {
        return [
            OrderPlaced::class => 'onOrderPlaced',
            OrderShipped::class => 'onOrderShipped',
        ];
    }
}
