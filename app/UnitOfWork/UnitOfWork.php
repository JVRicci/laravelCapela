<?php

namespace App\UnitOfWork;

use App\Repositories\Contracts\IContatoRepository;
use App\Repositories\Contracts\IEnderecoRepository;
use App\Repositories\Contracts\IUnitOfWork;

use Illuminate\Support\Facades\DB;
use Override;
use Throwable;

class UnitOfWork implements IUnitOfWork{
    private ?IContatoRepository $contato = null;
    private ?IEnderecoRepository $endereco = null;

    public function beginTransaction(): void {
        DB::beginTransaction();
    }

    public function commit(): void {
        DB::commit();
    }

    public function rollback(): void {
        DB::rollBack();
    }

    public function execute(callable $callable): mixed {
        $this->beginTransaction();

        try {
            $result = $callable($this);
            $this->commit();

            return $result;
        }
        catch (Throwable $e) {
            $this->rollback();
            throw $e;
        }
    }

    public function endereco(): IEnderecoRepository
    {
        return $this->endereco ??= app(IEnderecoRepository::class);
    }

    public function contato(): IContatoRepository
    {
        return $this->contato ??= app(IContatoRepository::class);
    }
}