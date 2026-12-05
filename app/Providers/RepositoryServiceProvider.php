<?php

namespace App\Providers;

use App\Repositories\Contracts\IDizimistaRepository;
use App\Repositories\Contracts\IEnderecoRepository;
use App\Repositories\Contracts\IContatoRepository;
use App\Repositories\EnderecoRepository;
use App\Repositories\ContatoRepository;
use App\Repositories\Contracts\IUnitOfWork;
use App\UnitOfWork\UnitOfWork;
use Inertia\ServiceProvider;

class RepositoryServiceProvider extends ServiceProvider {
    public function register(): void{
        $this->app->bind(IDizimistaRepository::class);
        $this->app->bind(IEnderecoRepository::class, EnderecoRepository::class);
        $this->app->bind(IContatoRepository::class, ContatoRepository::class);

        // Garante apenas uma instancia por requisição http
        $this->app->scoped(IUnitOfWork::class, UnitOfWork::class);
    }
}