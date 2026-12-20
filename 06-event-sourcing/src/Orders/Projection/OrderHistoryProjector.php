<?php

namespace App\Orders\Projection;

use App\EventSourcing\StoredEvent;
use App\Orders\Domain\Event\DiscountApplied;
use App\Orders\Domain\Event\OrderLineAdded;
use App\Orders\Domain\Event\OrderPaid;
use App\Orders\Domain\Event\OrderPlaced;
use Illuminate\Database\ConnectionInterface;

/** Audit read model: a human-readable line for every change. */
final class OrderHistoryProjector implements Projector
{
    public function __construct(private readonly ConnectionInterface $db) {}

    public function project(StoredEvent $stored): void
    {
        $e = $stored->event;
        $description = match (true) {
            $e instanceof OrderPlaced => "Zamówienie złożone przez klienta {$e->customerId}",
            $e instanceof OrderLineAdded => "Dodano {$e->quantity} × {$e->sku} po {$e->unitPriceInCents} gr",
            $e instanceof DiscountApplied => "Rabat {$e->percent}% (kod {$e->code})",
            $e instanceof OrderPaid => "Opłacono {$e->amountInCents} gr",
            default => null,
        };

        if ($description !== null) {
            $this->db->table('order_history')->insert([
                'order_id' => $e->orderId,
                'version' => $stored->version,
                'description' => $description,
                'happened_at' => $stored->recordedAt,
            ]);
        }
    }

    public function reset(): void
    {
        $this->db->table('order_history')->truncate();
    }
}
