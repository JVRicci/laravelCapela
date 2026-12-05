<?php

declare(strict_types=1);

namespace SSAP\Dizimo\Domain\Exceptions;

use SSAP\Shared\Domain\Exceptions\DomainException;
use SSAP\Shared\Domain\ValueObjects\Cpf;

final class CpfRegistered extends DomainException
{
    public function __construct(Cpf $cpf)
    {
        parent::__construct("Já existe um dizimista cadastrado com o CPF {$cpf->format()}.");
    }
}