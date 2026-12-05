<?php

declare(strict_types=1);

namespace SSAP\Shared\Domain\ValueObjects;

use SSAP\Shared\Domain\Exceptions\DomainException;

final class Endereco {
    // Logradouro
    public string $address;
    public string $cep;
    public string $number;
    public string $city;
    // Bairro
    public string $neighborhood;
    public string $uf;

    public function __construct(
        string $address,
        string $cep,
        string $number,
        string $city,
        string $neighborhood,
        string $uf,
    ){
        $this->address = trim($address);
        $this->cep = preg_replace('/\D/', '' ,$cep) ?? '';
        $this->number = trim($number);
        $this->city = trim($city);
        $this->neighborhood = trim($neighborhood);
        $this->uf = strtoupper(trim($uf));

        if($this->address === '') 
            throw new DomainException('O logradouro é obrigatório');

        if(strlen($this->cep) !== 8)
            throw new DomainException('CEP inválido. Deve conter 8 digitos.');

        if(strlen($this->uf) !== 2)
            throw new DomainException('UF deve conter exatamente 2 letras');
    }
}