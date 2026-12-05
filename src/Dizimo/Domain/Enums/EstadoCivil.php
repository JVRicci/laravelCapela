<?php

declare(strict_types= 1);

namespace SSAP\Dizimo\Domain\Enums;

enum EstadoCivil: string{
    case SOLTEIRO = 'solteiro';
    case CASADO = 'casado';
    case DIVORCIADO = 'divorciado';
    case AMASIADO = 'amasiado';
    case VIUVO = 'viuvo';

    /**
     * Verifica se o estado civil precisa de um cônjuge.
     * @return bool True se o estado civil precisa de um cônjuge, false caso contrário.
     */
    public function needSpouse(): bool{
        return match($this) {
            self::CASADO, self::AMASIADO => true,
            default => false
        };
    }
}