<?php

namespace Tests\Unit\Domain;

use App\Sales\Domain\Currency;
use App\Sales\Domain\Exception\CurrencyMismatchException;
use App\Sales\Domain\Money;
use PHPUnit\Framework\TestCase;

final class MoneyTest extends TestCase
{
    public function test_money_is_compared_by_value(): void
    {
        self::assertTrue((new Money(100, Currency::PLN))->equals(new Money(100, Currency::PLN)));
        self::assertFalse((new Money(100, Currency::PLN))->equals(new Money(100, Currency::EUR)));
    }

    public function test_adding_returns_a_new_object(): void
    {
        $a = new Money(100, Currency::PLN);
        $sum = $a->add(new Money(50, Currency::PLN));

        self::assertSame(100, $a->amountInCents);
        self::assertSame(150, $sum->amountInCents);
    }

    public function test_currencies_cannot_be_mixed(): void
    {
        $this->expectException(CurrencyMismatchException::class);

        (new Money(100, Currency::PLN))->add(new Money(100, Currency::EUR));
    }

    public function test_amount_cannot_be_negative(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        new Money(-1, Currency::PLN);
    }
}
