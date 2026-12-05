<?php

declare(strict_types=1);

namespace SSAP\Dizimo\Domain\Enums;

enum TipoCasamento: string
{
    case NENHUM = 'nenhum';
    case IGREJA = 'igreja';
    case CIVIL = 'civil';
    case AMBOS = 'ambos';
}