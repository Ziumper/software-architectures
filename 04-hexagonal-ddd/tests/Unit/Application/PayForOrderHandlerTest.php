<?php

namespace Tests\Unit\Application;

use App\Sales\Application\PayForOrder;
use App\Sales\Application\PayForOrderHandler;
use App\Sales\Application\Port\EventPublisher;
use App\Sales\Application\Port\PaymentGateway;
use App\Sales\Application\Port\TransactionManager;
use App\Sales\Domain\Currency;
use App\Sales\Domain\Event\OrderPaid;
use App\Sales\Domain\Exception\OrderCannotBePaidException;
use App\Sales\Domain\Money;
use App\Sales\Domain\OrderId;
use App\Sales\Domain\OrderStatus;
use App\Sales\Infrastructure\Persistence\InMemoryOrderRepository;
use PHPUnit\Framework\TestCase;
use Tests\Unit\Domain\OrderMother;

/** The use case tested with in-memory adapters plugged into the ports. */
final class PayForOrderHandlerTest extends TestCase
{
    private InMemoryOrderRepository $orders;

    /** @var list<array{OrderId, Money}> */
    private array $charges = [];

    /** @var list<object> */
    private array $published = [];

    private PayForOrderHandler $handler;

    protected function setUp(): void
    {
        $this->orders = new InMemoryOrderRepository();
        $test = $this;

        $payments = new class ($test) implements PaymentGateway {
            public function __construct(private PayForOrderHandlerTest $test) {}

            public function charge(OrderId $orderId, Money $amount, string $paymentToken): string
            {
                $this->test->recordCharge($orderId, $amount);

                return 'tx_test';
            }
        };
        $events = new class ($test) implements EventPublisher {
            public function __construct(private PayForOrderHandlerTest $test) {}

            public function publish(object ...$events): void
            {
                $this->test->recordEvents($events);
            }
        };
        $transactions = new class () implements TransactionManager {
            public function transactional(callable $operation): mixed
            {
                return $operation();
            }
        };

        $this->handler = new PayForOrderHandler($this->orders, $payments, $events, $transactions);
    }

    public function recordCharge(OrderId $id, Money $amount): void
    {
        $this->charges[] = [$id, $amount];
    }

    /** @param list<object> $events */
    public function recordEvents(array $events): void
    {
        array_push($this->published, ...$events);
    }

    public function test_it_charges_saves_and_publishes(): void
    {
        $order = OrderMother::withTotal(5_000, Currency::PLN);
        $order->releaseEvents();
        $this->orders->save($order);

        ($this->handler)(new PayForOrder($order->id()->value, 5_000, 'PLN', 'tok_123'));

        self::assertSame(OrderStatus::Paid, $this->orders->get($order->id())->status());
        self::assertCount(1, $this->charges);
        self::assertInstanceOf(OrderPaid::class, $this->published[0]);
    }

    public function test_it_does_not_charge_twice(): void
    {
        $order = OrderMother::withTotal(5_000, Currency::PLN);
        $this->orders->save($order);
        ($this->handler)(new PayForOrder($order->id()->value, 5_000, 'PLN', 'tok_123'));

        try {
            ($this->handler)(new PayForOrder($order->id()->value, 5_000, 'PLN', 'tok_123'));
            self::fail('Expected OrderCannotBePaidException');
        } catch (OrderCannotBePaidException) {
            self::assertCount(1, $this->charges, 'the domain refused before the gateway was called');
        }
    }
}
