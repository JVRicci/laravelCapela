<?php

declare(strict_types= 1);

namespace SSAP\Dizimo\Domain\Entities;

use DateTimeImmutable;
use SSAP\Dizimo\Domain\Enums\EstadoCivil;
use SSAP\Dizimo\Domain\Enums\StatusDizimista;
use SSAP\Dizimo\Domain\Enums\TipoCasamento;
use SSAP\Shared\Domain\Exceptions\DomainException;
use SSAP\Shared\Domain\ValueObjects\Contato;
use SSAP\Shared\Domain\ValueObjects\Cpf;
use SSAP\Shared\Domain\ValueObjects\Endereco;

final class Dizimista {
    private function __construct(
        private ?int $id,
        private string $name,
        private Cpf $cpf,
        private DateTimeImmutable $birthday,
        private EstadoCivil $civilState,
        private ?TipoCasamento $weddingType,
        private ?string $spouse,
        private ?DateTimeImmutable $spouseBirthDay,
        private Endereco $address,
        private Contato $contact,
        private StatusDizimista $status,
    ) {
        $this->name = trim($this->name);
        $this->spouse = $this->spouse !== null ? trim($this->spouse) : null;

        // Verifica se precisa de conjuge
        if (!$this->civilState->needSpouse()) {
            $this->weddingType = null;
            $this->spouse = null;
            $this->spouseBirthDay = null;
        }

        $this->validateInvariants();
    }

    public static function create(
        string $name,
        Cpf $cpf,
        DateTimeImmutable $birthday,
        EstadoCivil $civilState,
        ?TipoCasamento $weddingType,
        ?string $spouse,
        ?DateTimeImmutable $spouseBirthDay,
        Endereco $address,
        Contato $contact,
    ): self {
        return new self(
            null,
            $name,
            $cpf,
            $birthday,
            $civilState,
            $weddingType,
            $spouse,
            $spouseBirthDay,
            $address,
            $contact,
            StatusDizimista::ATIVO
        );
    }

    public function update(
        string $name,
        Cpf $cpf,
        DateTimeImmutable $birthday,
        EstadoCivil $civilState,
        ?TipoCasamento $weddingType,
        ?string $spouse,
        ?DateTimeImmutable $spouseBirthDay,
        Endereco $address,
        Contato $contact,
    ): self {
        return new self(
            $this->id,
            $name,
            $cpf,
            $birthday,
            $civilState,
            $weddingType,
            $spouse,
            $spouseBirthDay,
            $address,
            $contact,
            $this->status
        );
    }

    public function inactivate(): void
    {
        $this->status = StatusDizimista::INATIVO;
    }

    public function reactivate(): void
    {
        $this->status = StatusDizimista::ATIVO;
    }

    private function validateInvariants(): void{
        if($this->name === '')
            throw new DomainException('Nome não pode ser vazio');

        if($this->birthday > new DateTimeImmutable(('today'))) 
            throw new DomainException('A data de nascimento não pode ser futura');

        if($this->civilState->needSpouse() && ($this->spouse === null || $this->spouse === ''))
            throw new DomainException('Informe o nome do conjuge para o estadocivil selecionado');

    }

    public function id(): ?int { return $this->id; }
    public function name(): string { return $this->name; }
    public function cpf(): Cpf { return $this->cpf; }
    public function birthday(): DateTimeImmutable { return $this->birthday; }
    public function civilState(): EstadoCivil { return $this->civilState; }
    public function weddingType(): ?TipoCasamento { return $this->weddingType; }
    public function spouse(): ?string { return $this->spouse; }
    public function spouseBirthDay(): ?DateTimeImmutable { return $this->spouseBirthDay; }
    public function address(): Endereco { return $this->address; }
    public function contact(): Contato { return $this->contact; }
    public function status(): StatusDizimista { return $this->status; }
}