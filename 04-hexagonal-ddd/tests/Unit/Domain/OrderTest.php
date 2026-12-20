<?php

namespace Tests\Unit\Domain;

use App\Sales\Domain\Currency;
use App\Sales\Domain\Event\OrderCancelled;
use App\Sales\Domain\Event\OrderPaid;
use App\Sales\Domain\Event\OrderPlaced;
use App\Sales\Domain\Exception\CurrencyMismatchException;
use App\Sales\Domain\Exception\EmptyOrderException;
use App\Sales\Domain\Exception\InvalidPaymentAmountException;
use App\Sales\Domain\Exception\OrderCannotBePaidException;
use App\Sales\Domain\Money;
use App\Sales\Domain\Order;
use App\Sales\Domain\OrderId;
use App\Sales\Domain\OrderLine;
use App\Sales\Domain\OrderStatus;
use PHPUnit\Framework\TestCase;

/** Pure unit tests: no Laravel, no database. */
final class OrderTest extends TestCase
{
    public function test_an_order_needs_at_least_one_line(): void
    {
        $this->expectException(EmptyOrderException::class);

        Order::place(OrderId::generate(), 'customer-1', []);
    }

    public function test_lines_cannot_mix_currencies(): void
    {
        $this->expectException(CurrencyMismatchException::class);

        Order::place(OrderId::generate(), 'customer-1', [
            new OrderLine('A', 1, new Money(100, Currency::PLN)),
            new OrderLine('B', 1, new Money(100, Currency::EUR)),
        ]);
    }

    public function test_total_is_the_sum_of_line_subtotals(): void
    {
        $order = Order::place(OrderId::generate(), 'customer-1', [
            new OrderLine('A', 2, new Money(1_500, Currency::PLN)),
            new OrderLine('B', 1, new Money(250, Currency::PLN)),
        ]);

        self::assertTrue($order->total()->equals(new Money(3_250, Currency::PLN)));
    }

    public function test_placing_an_order_records_an_event(): void
    {
        $events = OrderMother::withTotal(10_000, Currency::PLN)->releaseEvents();

        self::assertCount(1, $events);
        self::assertInstanceOf(OrderPlaced::class, $events[0]);
    }

    public function test_paying_the_exact_total_marks_the_order_paid(): void
    {
        $order = OrderMother::withTotal(10_000, Currency::PLN);
        $order->releaseEvents();

        $order->pay(new Money(10_000, Currency::PLN));

        self::assertSame(OrderStatus::Paid, $order->status());
        self::assertInstanceOf(OrderPaid::class, $order->releaseEvents()[0]);
    }

    public function test_paid_order_cannot_be_paid_again(): void
    {
        $order = OrderMother::withTotal(10_000, Currency::PLN);
        $order->pay(new Money(10_000, Currency::PLN));

        $this->expectException(OrderCannotBePaidException::class);

        $order->pay(new Money(10_000, Currency::PLN));
    }

    public function test_payment_must_match_the_total(): void
    {
        $order = OrderMother::withTotal(10_000, Currency::PLN);

        $this->expectException(InvalidPaymentAmountException::class);

        $order->pay(new Money(9_999, Currency::PLN));
    }

    public function test_cancelling_a_paid_order_requests_a_refund(): void
    {
        $order = OrderMother::withTotal(10_000, Currency::PLN);
        $order->pay(new Money(10_000, Currency::PLN));
        $order->releaseEvents();

        $order->cancel('customer changed their mind');

        $event = $order->releaseEvents()[0];
        self::assertInstanceOf(OrderCancelled::class, $event);
        self::assertTrue($event->refundNeeded);
    }
}
