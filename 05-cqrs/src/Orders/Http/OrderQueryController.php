<?php

namespace App\Orders\Http;

use App\Orders\Bus\QueryBus;
use App\Orders\Read\Query\GetOrderDetails;
use App\Orders\Read\Query\ListCustomerOrders;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class OrderQueryController
{
    public function __construct(private readonly QueryBus $queries) {}

    public function listForCustomer(string $customerId, Request $request): JsonResponse
    {
        return new JsonResponse($this->queries->ask(new ListCustomerOrders(
            $customerId,
            $request->query('status'),
            (int) $request->query('page', '1'),
        )));
    }

    public function details(string $orderId): JsonResponse
    {
        $view = $this->queries->ask(new GetOrderDetails($orderId));

        return $view === null
            ? new JsonResponse(['error' => 'Not found'], 404)
            : new JsonResponse($view);
    }
}
