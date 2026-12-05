<?php
declare(strict_types=1);

namespace SSAP\Shared\Infrastructure\Persistence;

use Illuminate\Support\Facades\DB;
use SSAP\Shared\Application\Contracts\TransactionManager;

final class LaravelTransactionManager implements TransactionManager{
    public function execute(callable $callable): mixed {
        return DB::transaction($callable);
    }
}