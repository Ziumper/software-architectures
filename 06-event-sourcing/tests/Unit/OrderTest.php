<?php

namespace Tests\Unit;

use App\EventSourcing\ConcurrencyException;
use App\EventSourcing\InMemoryEventStore;
use App\Orders\Domain\Event\DiscountApplied;
use App\Orders\Domain\Event\OrderLineAdded;
use App\Orders\Domain\Event\OrderPaid;
use App\Orders\Domain\Event\OrderPlaced;
use App\Orders\Domain\Order;
use App\Orders\Domain\OrderRepository;
use PHPUnit\Framework\TestCase;

/** Given events → when command → then new events. No database, no Laravel. */
final class OrderTest extends TestCase
{
    public function test_paying_records_order_paid_with_the_discounted_total(): void
    {
        $order = Order::reconstituteFrom([
            new OrderPlaced('o-1', 'c-1'),
            new OrderLineAdded('o-1', 'BOOK-1', 2, 5_000),
            new DiscountApplied('o-1', 'WELCOME10', 10),
        ]);

        $order->pay(9_000);

        self::assertEquals([new OrderPaid('o-1', 9_000)], $order->releaseEvents());
    }

    public function test_a_paid_order_cannot_be_changed(): void
    {
        $order = Order::reconstituteFrom([
            new OrderPlaced('o-1', 'c-1'),
            new OrderLineAdded('o-1', 'BOOK-1', 1, 5_000),
            new OrderPaid('o-1', 5_000),
        ]);

        $this->expectException(\DomainException::class);

        $order->addLine('PEN-1', 1, 500);
    }

    public function test_only_one_discount_is_allowed(): void
    {
        $order = Order::reconstituteFrom([new OrderPlaced('o-1', 'c-1'), new DiscountApplied('o-1', 'A', 10)]);

        $this->expectException(\DomainException::class);

        $order->applyDiscount('B', 5);
    }

    public function test_the_state_can_be_read_at_any_point_in_time(): void
    {
        $times = [
            new \DateTimeImmutable('2026-12-01 10:00'),
            new \DateTimeImmutable('2026-12-01 10:05'),
            new \DateTimeImmutable('2026-12-02 09:00'),
        ];
        $store = new InMemoryEventStore(function () use (&$times) {
            return array_shift($times);
        });
        $repository = new OrderRepository($store);

        $order = Order::place('o-1', 'c-1');
        $order->addLine('BOOK-1', 2, 5_000);
        $repository->save($order);                        // two events at 10:00 and 10:05

        $order = $repository->get('o-1');
        $order->applyDiscount('WELCOME10', 10);
        $repository->save($order);                        // one event the next day

        self::assertSame(10_000, $repository->get('o-1', until: new \DateTimeImmutable('2026-12-01 12:00'))->totalInCents());
        self::assertSame(9_000, $repository->get('o-1')->totalInCents());
    }

    public function test_concurrent_writes_to_the_same_stream_are_rejected(): void
    {
        $repository = new OrderRepository(new InMemoryEventStore());
        $repository->save(Order::place('o-1', 'c-1'));

        $first = $repository->get('o-1');
        $second = $repository->get('o-1');

        $first->addLine('BOOK-1', 1, 5_000);
        $repository->save($first);

        $second->addLine('PEN-1', 1, 500);

        $this->expectException(ConcurrencyException::class);
        $repository->save($second);
    }
}
