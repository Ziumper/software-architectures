<?php

namespace App\Payments;

use App\Payments\Command\CapturePayment;
use App\Payments\Command\RefundPayment;
use App\Payments\Event\PaymentCaptured;
use App\Payments\Event\PaymentFailed;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/** Simplified Payments module. Amounts above 1 000 zł are "declined" to show compensation. */
final class PaymentHandlers
{
    public const DECLINE_ABOVE_CENTS = 100_000;

    public function capture(CapturePayment $command): void
    {
        if ($command->amountInCents > self::DECLINE_ABOVE_CENTS) {
            event(new PaymentFailed($command->orderId, 'limit karty przekroczony'));

            return;
        }

        $paymentId = (string) Str::uuid();
        DB::table('payments')->insert([
            'id' => $paymentId, 'order_id' => $command->orderId,
            'amount_in_cents' => $command->amountInCents, 'status' => 'captured',
        ]);

        event(new PaymentCaptured($command->orderId, $paymentId));
    }

    /** Compensation: money cannot be "rolled back", it has to be refunded. */
    public function refund(RefundPayment $command): void
    {
        DB::table('payments')->where('id', $command->paymentId)->update(['status' => 'refunded']);
    }
}
