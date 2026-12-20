<?php

namespace App\Orders\Projection;

use App\EventSourcing\StoredEvent;
use App\Orders\Domain\Event\DiscountApplied;
use App\Orders\Domain\Event\OrderLineAdded;
use App\Orders\Domain\Event\OrderPaid;
use App\Orders\Domain\Event\OrderPlaced;
use Illuminate\Database\ConnectionInterface;

/** Current-state read model for lists: one row per order. */
final class OrderTotalsProjector implements Projector
{
    public function __construct(private readonly ConnectionInterface $db) {}

    public function project(StoredEvent $stored): void
    {
        $e = $stored->event;
        $table = $this->db->table('order_totals');

        match (true) {
            $e instanceof OrderPlaced => $table->insert([
                'order_id' => $e->orderId, 'customer_id' => $e->customerId,
                'subtotal_in_cents' => 0, 'discount_percent' => 0, 'paid' => false,
            ]),
            $e instanceof OrderLineAdded => $table->where('order_id', $e->orderId)
                ->increment('subtotal_in_cents', $e->quantity * $e->unitPriceInCents),
            $e instanceof DiscountApplied => $table->where('order_id', $e->orderId)
                ->update(['discount_percent' => $e->percent]),
            $e instanceof OrderPaid => $table->where('order_id', $e->orderId)->update(['paid' => true]),
            default => null,
        };
    }

    public function reset(): void
    {
        $this->db->table('order_totals')->truncate();
    }
}
