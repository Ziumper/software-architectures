<?php

namespace Tests\Unit;

use App\Fulfillment\OrderFulfillmentProcess;
use App\Fulfillment\ProcessState;
use App\Inventory\Command\ReleaseStock;
use App\Inventory\Command\ReserveStock;
use App\Inventory\Event\StockReserved;
use App\Inventory\Event\StockUnavailable;
use App\Payments\Command\CapturePayment;
use App\Payments\Event\PaymentCaptured;
use App\Payments\Event\PaymentFailed;
use App\Sales\Command\CancelOrder;
use App\Sales\Command\ConfirmOrder;
use App\Sales\Event\OrderPlaced;
use App\Shipping\Command\ShipOrder;
use App\Shipping\Event\OrderShipped;
use PHPUnit\Framework\TestCase;

/** The whole process logic, tested without Laravel, queues or a database. */
final class OrderFulfillmentProcessTest extends TestCase
{
    private \DateTimeImmutable $now;

    protected function setUp(): void
    {
        $this->now = new \DateTimeImmutable('2026-12-20 12:00');
    }

    public function test_happy_path(): void
    {
        [$process, $commands] = OrderFulfillmentProcess::start($this->placed(), $this->now);
        self::assertInstanceOf(ReserveStock::class, $commands[0]);

        $commands = $process->handle(new StockReserved('o-1', 'r-1'), $this->now);
        self::assertEquals([new CapturePayment('o-1', 5_000)], $commands);

        $commands = $process->handle(new PaymentCaptured('o-1', 'p-1'), $this->now);
        self::assertEquals([new ShipOrder('o-1', 'r-1')], $commands);

        $commands = $process->handle(new OrderShipped('o-1', 'PL123'), $this->now);
        self::assertEquals([new ConfirmOrder('o-1')], $commands);
        self::assertSame(ProcessState::Completed, $process->state());
    }

    public function test_failed_payment_releases_the_reserved_stock(): void
    {
        [$process] = OrderFulfillmentProcess::start($this->placed(), $this->now);
        $process->handle(new StockReserved('o-1', 'r-1'), $this->now);

        $commands = $process->handle(new PaymentFailed('o-1', 'declined'), $this->now);

        self::assertInstanceOf(ReleaseStock::class, $commands[0]);
        self::assertInstanceOf(CancelOrder::class, $commands[1]);
        self::assertSame(ProcessState::Cancelled, $process->state());
    }

    public function test_missing_stock_cancels_without_compensation(): void
    {
        [$process] = OrderFulfillmentProcess::start($this->placed(), $this->now);

        $commands = $process->handle(new StockUnavailable('o-1', 'BOOK-1'), $this->now);

        self::assertCount(1, $commands);
        self::assertInstanceOf(CancelOrder::class, $commands[0]);
    }

    public function test_duplicate_events_are_ignored(): void
    {
        [$process] = OrderFulfillmentProcess::start($this->placed(), $this->now);
        $process->handle(new StockReserved('o-1', 'r-1'), $this->now);

        self::assertSame([], $process->handle(new StockReserved('o-1', 'r-1'), $this->now));
        self::assertSame(ProcessState::AwaitingPayment, $process->state());
    }

    public function test_a_stuck_step_times_out_and_compensates(): void
    {
        [$process] = OrderFulfillmentProcess::start($this->placed(), $this->now);
        $process->handle(new StockReserved('o-1', 'r-1'), $this->now);
        $limit = new \DateInterval('PT30M');

        self::assertSame([], $process->timeOut($this->now->modify('+10 minutes'), $limit));

        $commands = $process->timeOut($this->now->modify('+31 minutes'), $limit);
        self::assertInstanceOf(ReleaseStock::class, $commands[0]);
        self::assertSame(ProcessState::Cancelled, $process->state());
    }

    private function placed(): OrderPlaced
    {
        return new OrderPlaced('o-1', 5_000, [['sku' => 'BOOK-1', 'quantity' => 1]]);
    }
}
