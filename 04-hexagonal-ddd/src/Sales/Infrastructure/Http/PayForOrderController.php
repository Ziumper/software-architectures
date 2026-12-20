<?php

namespace App\Sales\Infrastructure\Http;

use App\Sales\Application\PayForOrder;
use App\Sales\Application\PayForOrderHandler;
use App\Sales\Domain\Exception\InvalidPaymentAmountException;
use App\Sales\Domain\Exception\OrderCannotBePaidException;
use App\Sales\Domain\Exception\OrderNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

/** Driving adapter: translates HTTP into a command and domain errors into HTTP codes. */
final class PayForOrderController
{
    public function __invoke(string $orderId, Request $request, PayForOrderHandler $handler): Response|JsonResponse
    {
        $data = $request->validate([
            'amountInCents' => ['required', 'integer', 'min:0'],
            'currency' => ['required', 'string', 'size:3'],
            'paymentToken' => ['required', 'string'],
        ]);

        try {
            $handler(new PayForOrder($orderId, $data['amountInCents'], $data['currency'], $data['paymentToken']));
        } catch (OrderNotFoundException $e) {
            return new JsonResponse(['error' => $e->getMessage()], 404);
        } catch (OrderCannotBePaidException $e) {
            return new JsonResponse(['error' => $e->getMessage()], 409);
        } catch (InvalidPaymentAmountException $e) {
            return new JsonResponse(['error' => $e->getMessage()], 422);
        }

        return response()->noContent();
    }
}
