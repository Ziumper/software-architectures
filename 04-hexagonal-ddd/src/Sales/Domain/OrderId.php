<?php

namespace App\Sales\Domain;

final readonly class OrderId
{
    public function __construct(public string $value)
    {
        if (!preg_match('/^[0-9a-f-]{36}$/i', $value)) {
            throw new \InvalidArgumentException("Invalid order id: {$value}");
        }
    }

    public static function generate(): self
    {
        $bytes = random_bytes(16);
        $bytes[6] = chr(ord($bytes[6]) & 0x0f | 0x40);
        $bytes[8] = chr(ord($bytes[8]) & 0x3f | 0x80);

        return new self(vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($bytes), 4)));
    }

    public function equals(self $other): bool
    {
        return $this->value === $other->value;
    }
}
