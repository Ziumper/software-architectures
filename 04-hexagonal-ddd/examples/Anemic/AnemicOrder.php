<?php

namespace Examples\Anemic;

/**
 * ANTI-EXAMPLE: an anemic model. Only getters and setters, no rules.
 * Any code can put the order into any state.
 */
final class AnemicOrder
{
    private string $status = 'new';

    private int $totalInCents = 0;

    public function getStatus(): string
    {
        return $this->status;
    }

    public function setStatus(string $status): void
    {
        $this->status = $status;
    }

    public function getTotalInCents(): int
    {
        return $this->totalInCents;
    }

    public function setTotalInCents(int $totalInCents): void
    {
        $this->totalInCents = $totalInCents;
    }
}
