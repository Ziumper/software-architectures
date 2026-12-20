<?php

namespace App\Sales\Infrastructure\Http;

use App\Sales\Application\PlaceOrder;
use App\Sales\Application\PlaceOrderHandler;
use App\Sales\Domain\Exception\UnsupportedCurrencyException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class PlaceOrderController
{
    public function __invoke(Request $request, PlaceOrderHandler $handler): JsonResponse
    {
        $data = $request->validate([
            'customerId' => ['required', 'string'],
            'currency' => ['required', 'string', 'size:3'],
            'lines' => ['required', 'array', 'min:1'],
            'lines.*.sku' => ['required', 'string'],
            'lines.*.quantity' => ['required', 'integer', 'min:1'],
            'lines.*.unitPriceInCents' => ['required', 'integer', 'min:0'],
        ]);

        try {
            $orderId = $handler(new PlaceOrder($data['customerId'], $data['currency'], $data['lines']));
        } catch (UnsupportedCurrencyException $e) {
            return new JsonResponse(['error' => $e->getMessage()], 422);
        }

        return new JsonResponse(['orderId' => $orderId], 201);
    }
}
