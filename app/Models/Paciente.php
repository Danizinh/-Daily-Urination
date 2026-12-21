<?php
require_once __DIR__ . '/Usuario.php';

class Paciente extends Usuario
{
    private ?int $idPaciente;
    private ?string $aniversario;
    private string $tel;
    private string $CEP;
    private string $endereco;
    private string $bairro;
    private string $cidade;
    private string $genero;
    private string $CPF;
    private string $UF;
    private ?int $idMedico;

    public function __construct(
        ?int $idPaciente,
        ?string $aniversario,
        string $tel,
        string $CEP,
        string $endereco,
        string $bairro,
        string $cidade,
        string $genero,
        string $CPF,
        string $UF,
        ?int $idMedico,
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

        $this->setIdPaciente($idPaciente);
        $this->setBirthday($aniversario);
        $this->setTel($tel);
        $this->setCEP($CEP);
        $this->setEndereco($endereco);
        $this->setBairro($bairro);
        $this->setCidade($cidade);
        $this->setGenero($genero);
        $this->setCPF($CPF);
        $this->setUF($UF);
        $this->setIdMedico($idMedico);
    }

    public static function __construct1(
        ?int $id,
        string $name,
        string $sobrenome,
        string $email,
        ?string $senha_crypt,
        ?string $aniversario,
        string $tel,
        string $CEP,
        string $endereco,
        string $bairro,
        string $cidade,
        string $genero,
        string $CPF,
        string $UF,
        ?int $idMedico,
        ?int $id_usuario
    ): self {
        return new self(
            $id,
            $aniversario,
            $tel,
            $CEP,
            $endereco,
            $bairro,
            $cidade,
            $genero,
            $CPF,
            $UF,
            $idMedico,
            $id_usuario,
            $name,
            $sobrenome,
            $email,
            $senha_crypt
        );
    }

    public function getIdPaciente(): ?int
    {
        return $this->idPaciente;
    }

    public function setIdPaciente(?int $idPaciente): void
    {
        $this->idPaciente = $idPaciente;
    }

    public function getIdUsuario(): ?int
    {
        return parent::getId();
    }

    // Mantido para compatibilidade com chamadas que usam o nome antigo.
    public function getid_usuario(): ?int
    {
        return $this->getIdUsuario();
    }

    public function getAniversario(): ?string
    {
        return $this->aniversario;
    }

    public function setBirthday(?string $newAniversario): void
    {
        $this->aniversario = $newAniversario;
    }

    public function getIdade(): ?int
    {
        if ($this->aniversario === null) {
            return null;
        }

        $dataNascimento = DateTimeImmutable::createFromFormat('!Y-m-d', $this->aniversario);
        $erros = DateTimeImmutable::getLastErrors();

        if (
            $dataNascimento === false
            || ($erros !== false && ($erros['warning_count'] > 0 || $erros['error_count'] > 0))
        ) {
            return null;
        }

        $hoje = new DateTimeImmutable('today');

        if ($dataNascimento > $hoje) {
            return null;
        }

        return $dataNascimento->diff($hoje)->y;
    }

    public function getTel(): string
    {
        return $this->tel;
    }

    public function setTel(string $newTel): void
    {
        $this->tel = $newTel;
    }

    public function getCEP(): string
    {
        return $this->CEP;
    }

    public function setCEP(string $newCEP): void
    {
        $this->CEP = $newCEP;
    }

    public function getEndereco(): string
    {
        return $this->endereco;
    }

    public function setEndereco(string $newEndereco): void
    {
        $this->endereco = $newEndereco;
    }

    public function getBairro(): string
    {
        return $this->bairro;
    }

    public function setBairro(string $newBairro): void
    {
        $this->bairro = $newBairro;
    }

    public function getCidade(): string
    {
        return $this->cidade;
    }

    public function setCidade(string $newCidade): void
    {
        $this->cidade = $newCidade;
    }

    public function getGenero(): string
    {
        return $this->genero;
    }

    public function setGenero(string $newGenero): void
    {
        $this->genero = $newGenero;
    }

    public function getCPF(): string
    {
        return $this->CPF;
    }

    public function setCPF(string $newCPF): void
    {
        $this->CPF = $newCPF;
    }

    public function getUF(): string
    {
        return $this->UF;
    }

    public function setUF(string $UF): void
    {
        $this->UF = $UF;
    }

    public function getIdMedico(): ?int
    {
        return $this->idMedico;
    }

    public function setIdMedico(?int $newIdMedico): void
    {
        $this->idMedico = $newIdMedico;
    }
}
