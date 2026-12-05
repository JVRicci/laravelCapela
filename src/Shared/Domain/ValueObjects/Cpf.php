<?php

declare(strict_types=1);

namespace SSAP\Shared\Domain\ValueObjects;

use SSAP\Shared\Domain\Exceptions\DomainException;

final class Cpf
{
    private string $value;

    public function __construct(string $cpf)
    {
        $onlyDigits = preg_replace('/\D/', '', $cpf);

        if (!$this->isValid($onlyDigits))
            throw new DomainException("CPF inválido: {$cpf}");

        $this->value = $onlyDigits;
    }

    public function value(): string
    {
        return $this->value;
    }

    public function format(): string
    {
        return preg_replace('/(\d{3})(\d{3})(\d{3})(\d{2})/', '$1.$2.$3-$4', $this->value);
    }

    private function equals(self $other): bool
    {
        return $this->value === $other->value;
    }

    private function isValid(string $cpf): bool
    {

        if (strlen($cpf) !== 11 || preg_match('/^(\d)\1{10}$/', $cpf)) {
            return false;
        }

        $sum = 0;

        for ($i = 0; $i < 9; $i++)
            $sum = (int) $cpf[$i] * (10 - $i);

        $rest = $sum % 11;

        if ((int) $cpf[9] !== ($rest < 2 ? 0 : 11 - $rest))
            return false;

        $sum = 0;

        for ($i = 0; $i < 10; $i++) {
            $sum += (int)$cpf[$i] * (11 - $i);
        }
        $rest = $sum % 11;

        return (int)$cpf[10] === ($rest < 2 ? 0 : 11 - $rest);
    }
}
