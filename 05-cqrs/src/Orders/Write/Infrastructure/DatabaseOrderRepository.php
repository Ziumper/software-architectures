<?php

namespace App\Orders\Write\Infrastructure;

use App\Orders\Write\Domain\Order;
use App\Orders\Write\Domain\OrderRepository;
use App\Orders\Write\Domain\OrderStatus;
use Illuminate\Contracts\Events\Dispatcher;
use Illuminate\Database\ConnectionInterface;

final class DatabaseOrderRepository implements OrderRepository
{
    public function __construct(
        private readonly ConnectionInterface $db,
        private readonly Dispatcher $events,
    ) {}

    public function get(string $id): Order
    {
        $row = $this->db->table('orders')->where('id', $id)->first()
            ?? throw new \DomainException("Order {$id} not found.");

        return Order::reconstitute(
            $row->id,
            $row->customer_id,
            json_decode($row->lines, true, flags: JSON_THROW_ON_ERROR),
            OrderStatus::from($row->status),
            $row->tracking_number,
        );
    }

    public function save(Order $order): void
    {
        $data = $order->toPersistence();
        $data['lines'] = json_encode($data['lines'], JSON_THROW_ON_ERROR);

        $this->db->table('orders')->updateOrInsert(['id' => $data['id']], $data);

        // The read side learns about changes only through events.
        foreach ($order->releaseEvents() as $event) {
            $this->events->dispatch($event);
        }
    }
}
