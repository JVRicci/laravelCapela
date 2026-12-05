<?php

declare(strict_types=1);

namespace SSAP\Dizimo\Domain\Exceptions;

use SSAP\Shared\Domain\Exceptions\DomainException;

final class DizimistNotFound extends DomainException
{
    public function __construct(int $id)
    {
        parent::__construct("Dizimista #{$id} não encontrado.");
    }
}