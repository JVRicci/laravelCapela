<?php
declare(strict_types= 1);

namespace SSAP\Shared\Application\Contracts;

interface TransactionManager
{
    /**
     * @template T
     * @param callable(): mixed $callable
     * @return mixed
     */
    public function execute(callable $callable): mixed;
}