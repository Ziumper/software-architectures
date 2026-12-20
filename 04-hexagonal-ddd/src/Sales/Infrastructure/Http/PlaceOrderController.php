<?php

namespace App\Sales\Infrastructure\Http;

use App\Sales\Application\PlaceOrder;
use App\Sales\Application\PlaceOrderHandler;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class PlaceOrderController
{
    public function __invoke(Request $request, PlaceOrderHandler $handler): JsonResponse
    {
        $data = $request->validate([
            'customerId' => ['required', 'string'],
            'currency' => ['required', 'in:PLN,EUR,USD'],
            'lines' => ['required', 'array', 'min:1'],
            'lines.*.sku' => ['required', 'string'],
            'lines.*.quantity' => ['required', 'integer', 'min:1'],
            'lines.*.unitPriceInCents' => ['required', 'integer', 'min:0'],
        ]);

        $id = $handler(new PlaceOrder($data['customerId'], $data['currency'], $data['lines']));

        return new JsonResponse(['orderId' => $id->value], 201);
    }
}
