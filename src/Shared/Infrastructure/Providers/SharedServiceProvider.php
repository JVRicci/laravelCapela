<?php
declare(strict_types= 1);

namespace SSAP\Shared\Infrastructure\Providers;

use Illuminate\Support\ServiceProvider;
use SSAP\Shared\Infrastructure\Persistence\LaravelTransactionManager;
use SSAP\Shared\Application\Contracts\TransactionManager;

final class SharedServiceProvider extends ServiceProvider {
    public function register(): void
    {
        $this->app->bind(TransactionManager::class, LaravelTransactionManager::class);
    }
}