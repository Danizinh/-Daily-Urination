<?php

require_once __DIR__ . '/Usuario.php';

class Medico extends Usuario
{
    private ?int $idMedico;
    private string $nameMedico;
    private ?int $crm;

    public function __construct(
        ?int $idMedico,
        string $nameMedico,
        ?int $crm,
        ?int $idUsuario,
        string $name = '',
        string $sobrenome = '',
        string $email = '',
        ?string $senha_crypt = null
    ) {
        parent::__construct(
            $idUsuario,
            $name,
            $sobrenome,
            $email,
            $senha_crypt
        );

        $this->setIdMedico($idMedico);
        $this->setNameMedico($nameMedico);
        $this->setCrm($crm);
    }

    public static function __construct2(
        ?int $id,
        string $nameMedico,
        ?int $crm,
        ?int $idUsuario,
        string $name,
        string $senha_crypt,
        string $email,
        string $sobrenome = ''
    ): self {
        return new self(
            $id,
            $nameMedico,
            $crm,
            $idUsuario,
            $name,
            $sobrenome,
            $email,
            $senha_crypt
        );
    }

    public function getIdMedico(): ?int
    {
        return $this->idMedico;
    }

    public function setIdMedico(?int $idMedico): void
    {
        $this->idMedico = $idMedico;
    }

    public function getNameMedico(): string
    {
        return $this->nameMedico;
    }

    public function setNameMedico(string $nameMedico): void
    {
        $this->nameMedico = $nameMedico;
    }

    public function getCrm(): ?int
    {
        return $this->crm;
    }

    public function setCrm(?int $crm): void
    {
        $this->crm = $crm;
    }

    public function getIdUsuario(): ?int
    {
        return parent::getId();
    }
}
