<?php

namespace App\Orders\Read\Query;

use Illuminate\Database\ConnectionInterface;

final class GetOrderDetailsHandler
{
    public function __construct(private readonly ConnectionInterface $db) {}

    public function __invoke(GetOrderDetails $query): ?OrderSummaryView
    {
        $row = $this->db->table('order_summaries')->where('order_id', $query->orderId)->first();

        return $row === null ? null : OrderSummaryView::fromRow($row);
    }
}
