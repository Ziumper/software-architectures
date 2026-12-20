<?php

namespace App\Fulfillment;

use App\Inventory\Command\ReleaseStock;
use App\Inventory\Command\ReserveStock;
use App\Inventory\Event\StockReserved;
use App\Inventory\Event\StockUnavailable;
use App\Payments\Command\CapturePayment;
use App\Payments\Command\RefundPayment;
use App\Payments\Event\PaymentCaptured;
use App\Payments\Event\PaymentFailed;
use App\Sales\Command\CancelOrder;
use App\Sales\Command\ConfirmOrder;
use App\Sales\Event\OrderPlaced;
use App\Shipping\Command\ShipOrder;
use App\Shipping\Event\OrderShipped;

/**
 * Process Manager (saga orchestration) for one order.
 *
 * It holds the state of a long-running process, reacts to events from several modules
 * and decides which command to send next, including compensations when a step fails.
 * It does not send anything itself: every method returns the commands to dispatch,
 * which keeps it free of framework code and easy to test.
 */
final class OrderFulfillmentProcess
{
    private function __construct(
        public readonly string $orderId,
        private ProcessState $state,
        private int $amountInCents,
        private ?string $reservationId = null,
        private ?string $paymentId = null,
        private ?string $failureReason = null,
        private \DateTimeImmutable $lastStepAt = new \DateTimeImmutable(),
    ) {}

    /** @return array{self, list<object>} */
    public static function start(OrderPlaced $event, \DateTimeImmutable $now): array
    {
        $process = new self($event->orderId, ProcessState::AwaitingStock, $event->amountInCents, lastStepAt: $now);

        return [$process, [new ReserveStock($event->orderId, $event->items)]];
    }

    /** @return list<object> commands to dispatch */
    public function handle(object $event, \DateTimeImmutable $now): array
    {
        if (!$this->isExpected($event)) {
            return []; // duplicate or out-of-order delivery: ignore (idempotency)
        }
        $this->lastStepAt = $now;

        return match (true) {
            $event instanceof StockReserved => $this->onStockReserved($event),
            $event instanceof StockUnavailable => $this->cancel("Brak towaru: {$event->sku}"),
            $event instanceof PaymentCaptured => $this->onPaymentCaptured($event),
            $event instanceof PaymentFailed => $this->compensate("Płatność odrzucona: {$event->reason}"),
            $event instanceof OrderShipped => $this->complete(),
        };
    }

    /** Called by the scheduler when no answer came in time. @return list<object> */
    public function timeOut(\DateTimeImmutable $now, \DateInterval $limit): array
    {
        if ($this->state->isFinished() || $this->lastStepAt->add($limit) > $now) {
            return [];
        }

        return $this->compensate("Przekroczono czas oczekiwania w stanie {$this->state->value}");
    }

    private function isExpected(object $event): bool
    {
        return match ($this->state) {
            ProcessState::AwaitingStock => $event instanceof StockReserved || $event instanceof StockUnavailable,
            ProcessState::AwaitingPayment => $event instanceof PaymentCaptured || $event instanceof PaymentFailed,
            ProcessState::AwaitingShipment => $event instanceof OrderShipped,
            default => false,
        };
    }

    /** @return list<object> */
    private function onStockReserved(StockReserved $event): array
    {
        $this->reservationId = $event->reservationId;
        $this->state = ProcessState::AwaitingPayment;

        return [new CapturePayment($this->orderId, $this->amountInCents)];
    }

    /** @return list<object> */
    private function onPaymentCaptured(PaymentCaptured $event): array
    {
        $this->paymentId = $event->paymentId;
        $this->state = ProcessState::AwaitingShipment;

        return [new ShipOrder($this->orderId, $this->reservationId)];
    }

    /** @return list<object> */
    private function complete(): array
    {
        $this->state = ProcessState::Completed;

        return [new ConfirmOrder($this->orderId)];
    }

    /**
     * Undo the steps that already succeeded, in reverse order, then cancel the order.
     *
     * @return list<object>
     */
    private function compensate(string $reason): array
    {
        $this->state = ProcessState::Compensating;
        $commands = [];

        if ($this->paymentId !== null) {
            $commands[] = new RefundPayment($this->orderId, $this->paymentId);
        }
        if ($this->reservationId !== null) {
            $commands[] = new ReleaseStock($this->orderId, $this->reservationId);
        }

        return [...$commands, ...$this->cancel($reason)];
    }

    /** @return list<object> */
    private function cancel(string $reason): array
    {
        $this->state = ProcessState::Cancelled;
        $this->failureReason = $reason;

        return [new CancelOrder($this->orderId, $reason)];
    }

    public function state(): ProcessState
    {
        return $this->state;
    }

    // ---- persistence ------------------------------------------------------------

    /** @return array<string, mixed> */
    public function toRow(): array
    {
        return [
            'order_id' => $this->orderId,
            'state' => $this->state->value,
            'amount_in_cents' => $this->amountInCents,
            'reservation_id' => $this->reservationId,
            'payment_id' => $this->paymentId,
            'failure_reason' => $this->failureReason,
            'last_step_at' => $this->lastStepAt->format('Y-m-d H:i:s'),
        ];
    }

    public static function fromRow(object $row): self
    {
        return new self(
            $row->order_id,
            ProcessState::from($row->state),
            (int) $row->amount_in_cents,
            $row->reservation_id,
            $row->payment_id,
            $row->failure_reason,
            new \DateTimeImmutable($row->last_step_at),
        );
    }
}
