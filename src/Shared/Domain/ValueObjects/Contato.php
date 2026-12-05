<?php

declare(strict_types= 1);

namespace SSAP\Shared\Domain\ValueObjects;

use SSAP\Shared\Domain\Exceptions\DomainException;

class Contato {
    private string $telephone;
    private string $cellphone;
    private string $email;
    
    public function __construct(string $telephone, string $cellphone, string $email) {
        $this->telephone = $telephone;
        $this->cellphone = $cellphone;
        $this->email = $email;

        if($this->telephone=== '' && $this->cellphone!== '')
            throw new DomainException('Informe pelo menos um telefone ou um celular');
    
        if($this->email !== '' && !filter_var($this->email, FILTER_VALIDATE_EMAIL)) 
            throw new DomainException("E-mail inválido: {$email}");
    }
}