<?php

namespace App\Sales\Application;

use App\Billing\Api\Event\InvoicePaid;
use App\Sales\Domain\OrderRepository;
use Illuminate\Contracts\Queue\ShouldQueue;

/**
 * Sales reacts to a Billing integration event. It knows the event (public API),
 * but nothing about invoices inside Billing.
 */
final class MarkOrderPaidWhenInvoicePaid implements ShouldQueue
{
    public function __construct(private readonly OrderRepository $orders) {}

    public function handle(InvoicePaid $event): void
    {
        $order = $this->orders->find($event->orderId);
        if ($order === null) {
            return;
        }

        $order->markAsPaid();
        $this->orders->save($order);
    }
}
