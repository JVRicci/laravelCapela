<?php

declare(strict_types=1);

namespace SSAP\Dizimo\Domain\Enums;

enum StatusDizimista: string
{
    case ATIVO = 'Ativo';
    case INATIVO = 'Inativo';
}