<?php

namespace App\Sales\Domain;

use App\Sales\Domain\Exception\CurrencyMismatchException;

/**
 * Value object: immutable, compared by value, validates itself.
 * Amounts are kept in cents as int, because floats are not for money.
 */
final readonly class Money
{
    public function __construct(
        public int $amountInCents,
        public Currency $currency,
    ) {
        if ($amountInCents < 0) {
            throw new \InvalidArgumentException('Amount cannot be negative.');
        }
    }

    public static function zero(Currency $currency): self
    {
        return new self(0, $currency);
    }

    public function add(self $other): self
    {
        $this->assertSameCurrency($other);

        return new self($this->amountInCents + $other->amountInCents, $this->currency);
    }

    public function multiply(int $times): self
    {
        return new self($this->amountInCents * $times, $this->currency);
    }

    public function equals(self $other): bool
    {
        return $this->amountInCents === $other->amountInCents
            && $this->currency === $other->currency;
    }

    public function __toString(): string
    {
        return sprintf('%d.%02d %s', intdiv($this->amountInCents, 100), $this->amountInCents % 100, $this->currency->value);
    }

    private function assertSameCurrency(self $other): void
    {
        if ($other->currency !== $this->currency) {
            throw new CurrencyMismatchException($this->currency, $other->currency);
        }
    }
}
