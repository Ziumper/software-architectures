<?php

namespace App\Sales\Domain;

use App\Sales\Domain\Event\OrderCancelled;
use App\Sales\Domain\Event\OrderPaid;
use App\Sales\Domain\Event\OrderPlaced;
use App\Sales\Domain\Exception\CurrencyMismatchException;
use App\Sales\Domain\Exception\EmptyOrderException;
use App\Sales\Domain\Exception\InvalidPaymentAmountException;
use App\Sales\Domain\Exception\OrderCannotBeCancelledException;
use App\Sales\Domain\Exception\OrderCannotBePaidException;

/**
 * Aggregate root. All changes go through methods named in the business language,
 * and every method protects the invariants: an invalid state cannot be reached.
 */
final class Order
{
    private OrderStatus $status = OrderStatus::New;

    /** @var list<object> */
    private array $events = [];

    /** @param list<OrderLine> $lines */
    private function __construct(
        private readonly OrderId $id,
        private readonly string $customerId,
        private array $lines,
    ) {
        if ($lines === []) {
            throw new EmptyOrderException();
        }

        $currency = $lines[0]->currency();
        foreach ($lines as $line) {
            if ($line->currency() !== $currency) {
                throw new CurrencyMismatchException($currency, $line->currency());
            }
        }
    }

    /** @param list<OrderLine> $lines */
    public static function place(OrderId $id, string $customerId, array $lines): self
    {
        $order = new self($id, $customerId, $lines);
        $order->events[] = new OrderPlaced($id, $customerId, $order->total());

        return $order;
    }

    /**
     * Rebuilds the aggregate from storage, without recording events.
     *
     * @param list<OrderLine> $lines
     */
    public static function reconstitute(OrderId $id, string $customerId, array $lines, OrderStatus $status): self
    {
        $order = new self($id, $customerId, $lines);
        $order->status = $status;

        return $order;
    }

    public function pay(Money $amount): void
    {
        if ($this->status !== OrderStatus::New) {
            throw new OrderCannotBePaidException($this->id, $this->status);
        }

        if (!$amount->equals($this->total())) {
            throw new InvalidPaymentAmountException($amount, $this->total());
        }

        $this->status = OrderStatus::Paid;
        $this->events[] = new OrderPaid($this->id, $amount);
    }

    public function cancel(string $reason): void
    {
        if (!in_array($this->status, [OrderStatus::New, OrderStatus::Paid], true)) {
            throw new OrderCannotBeCancelledException($this->id, $this->status);
        }

        $wasPaid = $this->status === OrderStatus::Paid;
        $this->status = OrderStatus::Cancelled;
        $this->events[] = new OrderCancelled($this->id, $reason, refundNeeded: $wasPaid);
    }

    public function total(): Money
    {
        return array_reduce(
            $this->lines,
            fn (Money $sum, OrderLine $line) => $sum->add($line->subtotal()),
            Money::zero($this->lines[0]->currency()),
        );
    }

    public function id(): OrderId
    {
        return $this->id;
    }

    public function customerId(): string
    {
        return $this->customerId;
    }

    public function status(): OrderStatus
    {
        return $this->status;
    }

    /** @return list<OrderLine> */
    public function lines(): array
    {
        return $this->lines;
    }

    /** @return list<object> */
    public function releaseEvents(): array
    {
        $events = $this->events;
        $this->events = [];

        return $events;
    }
}
