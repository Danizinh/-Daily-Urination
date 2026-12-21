<?php
include_once dirname(__DIR__, 3) . "/global/src/models/Usuario.php";
class Paciente extends Usuario
{
    private ?int $id;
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
    private ?int $id_usuario;

    function __construct(
    ?int $id, 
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
    ?int $id_usuario)
    {
        $this->setId($id);
        $this->setBirthday($aniversario);
        $this->setTel($tel);
        $this->setCEP($CEP);
        $this->setEndereco( $endereco);
        $this->setBairro($bairro);
        $this->setCidade($cidade);
        $this->setGenero($genero);
        $this->setCEP($CPF);
        $this->setUF($UF);
        $this->setidMedico($idMedico);
        $this->setId($id_usuario);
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
    )
    {
        $instance = new self(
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
            $id_usuario);

        $instance->name = $name;
        $instance->sobrenome = $sobrenome;
        $instance->email = $email;
        $instance->senha_crypt = $senha_crypt;

        return $instance;
    }

    public function getIdPaciente():?int 
    {
        return $this->id;
    }

    public function setIdPaciente(?int $id)
    {
        $this->id = $id;
    }

    public function getid_usuario():?int
    {
        return $this->id_usuario;
    }
    public function setId(?int $newid_usuario):void
    {
        $this->id_usuario = $newid_usuario;
    }
    public function getAniversario():?string
    {
        return $this->aniversario;
    }

    public function getIdade():?string
    {
        $ano = idate("Y");
        return ($ano - $this->aniversario->format("Y"));
    }
    public function setBirthday(?string $newAniversario):void
    {
        $this->aniversario = $newAniversario;
    }
    public function getTel():string
    {
        return $this->tel;
    }
    public function setTel($newTel)
    {
        $this->tel = $newTel;
    }
    public function getCEP()
    {
        return $this->CEP;
    }
    public function setCEP($newCEP)
    {
        $this->CEP = $newCEP;
    }

    public function getEndereco()
    {
        return $this->endereco;
    }
    public function setEndereco($newEndereco)
    {
        $this->endereco = $newEndereco;
    }
    public function getBairro()
    {
        return $this->bairro;
    }
    public function setBairro($newBairro)
    {
        $this->bairro = $newBairro;
    }



    public function getCidade()
    {
        return $this->cidade;
    }
    public function setCidade($newCidade)
    {
        $this->cidade = $newCidade;
    }

    public function getGenero()
    {
        return $this->genero;
    }
    public function setGenero($newGenero)
    {
        $this->genero = $newGenero;
    }

    public function getCPF()
    {
        return $this->CPF;
    }

    public function getUF()
    {
        return $this->UF;
    }

    public function setUF($UF): void
    {
        $this->UF = $UF;
    }

    public function setCPF($newCPF)
    {
        $this->CPF = $newCPF;
    }

    public function getidMedico()
    {
        return $this->idMedico;
    }
    public function setidMedico($newidMedico)
    {
        $this->idMedico = $newidMedico;
    }
}
