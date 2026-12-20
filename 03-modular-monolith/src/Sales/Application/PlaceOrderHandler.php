<?php

namespace App\Sales\Application;

use App\Dictionaries\Api\DictionariesFacade;
use App\Sales\Api\Event\OrderPlaced;
use App\Sales\Domain\Exception\UnsupportedCurrencyException;
use App\Sales\Domain\Order;
use App\Sales\Domain\OrderRepository;
use Illuminate\Contracts\Events\Dispatcher;
use Illuminate\Support\Str;

final class PlaceOrderHandler
{
    public function __construct(
        private readonly OrderRepository $orders,
        // Synchronous call to another module, only through its public API.
        private readonly DictionariesFacade $dictionaries,
        private readonly Dispatcher $events,
    ) {}

    public function __invoke(PlaceOrder $command): string
    {
        if (!$this->dictionaries->isSupportedCurrency($command->currency)) {
            throw new UnsupportedCurrencyException($command->currency);
        }

        $order = new Order((string) Str::uuid(), $command->customerId, $command->currency, $command->lines);
        $this->orders->save($order);

        // Asynchronous communication: Sales does not know who listens.
        $this->events->dispatch(new OrderPlaced(
            orderId: $order->id,
            customerId: $order->customerId,
            totalAmountInCents: $order->totalInCents(),
            currency: $order->currency,
        ));

        return $order->id;
    }
}
