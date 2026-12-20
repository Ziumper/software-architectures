<?php

namespace App\EventSourcing;

final class ConcurrencyException extends \RuntimeException
{
    public function __construct(string $streamId, int $expectedVersion)
    {
        parent::__construct("Stream {$streamId} was modified after version {$expectedVersion}.");
    }
}
