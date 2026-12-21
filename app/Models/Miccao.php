<?php

class Miccao
{
    private string $urgencia;
    private ?string $horario;
    private string $volume_Urinado;
    private ?int $idPaciente;
    private string $tipo;

    public function __construct(
        string $urgencia,
        ?string $horario,
        string $volume_Urinado,
        ?int $idPaciente,
        string $tipo
    ) {
        $this->setUrgencia($urgencia);
        $this->setHorario($horario);
        $this->setVolumeUrinado($volume_Urinado);
        $this->setIdPaciente($idPaciente);
        $this->setTipo($tipo);
    }

    /**
     * Mantém a assinatura antiga para compatibilidade temporária.
     * Os dados pessoais do paciente não pertencem ao registro de micção.
     */
    public static function __construct3(
        string $normal,
        string $urgencia,
        string $desconfortavel,
        ?string $horario,
        ?string $data,
        string $volume_Urinado,
        ?int $idPaciente,
        string $tipo,
        ?string $aniversario,
        string $tel,
        string $CEP,
        string $endereco,
        string $bairro,
        string $cidade,
        string $pais,
        string $estado,
        string $genero,
        string $CPF,
        ?int $idMedico,
        ?int $id_usuario
    ): self {
        return new self(
            $urgencia,
            $horario,
            $volume_Urinado,
            $idPaciente,
            $tipo
        );
    }

    public function getTipo(): string
    {
        return $this->tipo;
    }

    public function setTipo(string $tipo): void
    {
        $this->tipo = $tipo;
    }

    public function getUrgencia(): string
    {
        return $this->urgencia;
    }

    public function setUrgencia(string $newUrgencia): void
    {
        $this->urgencia = $newUrgencia;
    }

    public function getHorario(): ?string
    {
        return $this->horario;
    }

    public function setHorario(?string $newHorario): void
    {
        $this->horario = $newHorario;
    }

    public function getVolumeUrinado(): string
    {
        return $this->volume_Urinado;
    }

    public function setVolumeUrinado(string $newVolumeUrinado): void
    {
        $this->volume_Urinado = $newVolumeUrinado;
    }

    public function getIdPaciente(): ?int
    {
        return $this->idPaciente;
    }

    public function setIdPaciente(?int $newIdPaciente): void
    {
        $this->idPaciente = $newIdPaciente;
    }

    // Aliases para manter compatibilidade com chamadas existentes.
    public function getvolumeUrinado(): string
    {
        return $this->getVolumeUrinado();
    }

    public function getidPaciente(): ?int
    {
        return $this->getIdPaciente();
    }
}
