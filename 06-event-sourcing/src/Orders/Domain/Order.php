<?php

namespace App\Orders\Domain;

use App\EventSourcing\AggregateRoot;
use App\Orders\Domain\Event\DiscountApplied;
use App\Orders\Domain\Event\OrderLineAdded;
use App\Orders\Domain\Event\OrderPaid;
use App\Orders\Domain\Event\OrderPlaced;

/**
 * Event-sourced aggregate.
 * - Business methods check the rules and RECORD events. They never set fields directly.
 * - apply*() methods CHANGE STATE. They contain no rules, because they also run on replay
 *   of old events, which must always succeed.
 */
final class Order extends AggregateRoot
{
    private string $id;

    private bool $paid = false;

    private int $subtotalInCents = 0;

    private int $discountPercent = 0;

    public static function place(string $id, string $customerId): self
    {
        $order = new self();
        $order->recordThat(new OrderPlaced($id, $customerId));

        return $order;
    }

    public function addLine(string $sku, int $quantity, int $unitPriceInCents): void
    {
        $this->assertNotPaid();
        if ($quantity < 1) {
            throw new \DomainException('Quantity must be at least 1.');
        }

        $this->recordThat(new OrderLineAdded($this->id, $sku, $quantity, $unitPriceInCents));
    }

    public function applyDiscount(string $code, int $percent): void
    {
        $this->assertNotPaid();
        if ($this->discountPercent > 0) {
            throw new \DomainException('Only one discount per order.');
        }
        if ($percent < 1 || $percent > 50) {
            throw new \DomainException('Discount must be between 1 and 50%.');
        }

        $this->recordThat(new DiscountApplied($this->id, $code, $percent));
    }

    public function pay(int $amountInCents): void
    {
        $this->assertNotPaid();
        if ($this->subtotalInCents === 0) {
            throw new \DomainException('Cannot pay for an empty order.');
        }
        if ($amountInCents !== $this->totalInCents()) {
            throw new \DomainException("Expected {$this->totalInCents()}, got {$amountInCents}.");
        }

        $this->recordThat(new OrderPaid($this->id, $amountInCents));
    }

    public function totalInCents(): int
    {
        return intdiv($this->subtotalInCents * (100 - $this->discountPercent), 100);
    }

    public function isPaid(): bool
    {
        return $this->paid;
    }

    public function aggregateId(): string
    {
        return $this->id;
    }

    private function assertNotPaid(): void
    {
        if ($this->paid) {
            throw new \DomainException("Order {$this->id} is already paid.");
        }
    }

    // ---- state changes, no rules ------------------------------------------------

    protected function applyOrderPlaced(OrderPlaced $e): void
    {
        $this->id = $e->orderId;
    }

    protected function applyOrderLineAdded(OrderLineAdded $e): void
    {
        $this->subtotalInCents += $e->quantity * $e->unitPriceInCents;
    }

    protected function applyDiscountApplied(DiscountApplied $e): void
    {
        $this->discountPercent = $e->percent;
    }

    protected function applyOrderPaid(OrderPaid $e): void
    {
        $this->paid = true;
    }
}
