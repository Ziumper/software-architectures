<?php

namespace App\Orders\Read\Query;

use Illuminate\Database\ConnectionInterface;

/** A plain SQL query on the read model: no aggregate, no ORM, no mapping. */
final class ListCustomerOrdersHandler
{
    public function __construct(private readonly ConnectionInterface $db) {}

    /** @return list<OrderSummaryView> */
    public function __invoke(ListCustomerOrders $query): array
    {
        return $this->db->table('order_summaries')
            ->where('customer_id', $query->customerId)
            ->when($query->status, fn ($q, $status) => $q->where('status', $status))
            ->orderByDesc('placed_at')
            ->forPage($query->page, $query->perPage)
            ->get()
            ->map(fn (object $row) => OrderSummaryView::fromRow($row))
            ->all();
    }
}
