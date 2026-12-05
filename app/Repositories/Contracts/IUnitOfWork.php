<?php

namespace App\Repositories\Contracts;

use App\Repositories\Contracts\IEnderecoRepository;
use App\Repositories\Contracts\IContatoRepository;

interface IUnitOfWork {
    public function beginTransaction(): void;

    public function commit(): void;

    public function rollback(): void;

    public function execute(callable $callable): mixed;

    public function endereco(): IEnderecoRepository;

    public function contato(): IContatoRepository;
}