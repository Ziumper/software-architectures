<?php

namespace App\Orders\Http;

use App\EventSourcing\ConcurrencyException;
use App\Orders\Application\OrderService;
use App\Orders\Application\OrderStateAt;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

final class OrderController
{
    public function __construct(private readonly OrderService $orders) {}

    public function place(Request $request): JsonResponse
    {
        $id = (string) Str::uuid();
        $this->orders->place($id, $request->validate(['customerId' => ['required', 'string']])['customerId']);

        return new JsonResponse(['orderId' => $id], 201);
    }

    public function addLine(string $orderId, Request $request): JsonResponse
    {
        $d = $request->validate([
            'sku' => ['required', 'string'],
            'quantity' => ['required', 'integer'],
            'unitPriceInCents' => ['required', 'integer', 'min:0'],
        ]);

        return $this->run(fn () => $this->orders->addLine($orderId, $d['sku'], $d['quantity'], $d['unitPriceInCents']));
    }

    public function applyDiscount(string $orderId, Request $request): JsonResponse
    {
        $d = $request->validate(['code' => ['required', 'string'], 'percent' => ['required', 'integer']]);

        return $this->run(fn () => $this->orders->applyDiscount($orderId, $d['code'], $d['percent']));
    }

    public function pay(string $orderId, Request $request): JsonResponse
    {
        $d = $request->validate(['amountInCents' => ['required', 'integer']]);

        return $this->run(fn () => $this->orders->pay($orderId, $d['amountInCents']));
    }

    public function history(string $orderId): JsonResponse
    {
        return new JsonResponse(DB::table('order_history')->where('order_id', $orderId)->orderBy('version')->get());
    }

    public function stateAt(string $orderId, Request $request, OrderStateAt $stateAt): JsonResponse
    {
        $at = new \DateTimeImmutable($request->validate(['at' => ['required', 'date']])['at']);

        return new JsonResponse($stateAt($orderId, $at));
    }

    private function run(callable $action): JsonResponse
    {
        try {
            $action();
        } catch (ConcurrencyException $e) {
            return new JsonResponse(['error' => $e->getMessage()], 409);
        } catch (\DomainException $e) {
            return new JsonResponse(['error' => $e->getMessage()], 422);
        }

        return new JsonResponse(null, 204);
    }
}
