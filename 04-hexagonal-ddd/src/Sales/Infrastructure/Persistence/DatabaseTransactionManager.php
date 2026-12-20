<?php

namespace App\Sales\Infrastructure\Persistence;

use App\Sales\Application\Port\TransactionManager;
use Illuminate\Database\ConnectionInterface;

final class DatabaseTransactionManager implements TransactionManager
{
    public function __construct(private readonly ConnectionInterface $db) {}

    public function transactional(callable $operation): mixed
    {
        return $this->db->transaction($operation);
    }
}
