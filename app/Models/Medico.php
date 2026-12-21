<?php
require_once('Usuario.php');
class Medico extends Usuario
{
    private ?int $id;
    private string $nameMedico;
    private ?int $crm;
    protected ?int $idUsuario;

    public function __construct(
        ?int $id, 
        string $nameMedico, 
        ?int $crm,
        ?int $idUsuario
        ){
    
        $this->id = $id;
        $this->setNameMedico($nameMedico);
        $this->setcrm($crm);
        $this->setIdUsuario($idUsuario);
    }

    public static function __construct2(
        ?int $id,
        string $nameMedico,
        ?int $crm,
        ?int $idUsuario,
        string $name,
        string $senha_crypt,
        string $email
    ) {
        $instance = new self($id, $nameMedico, $crm,$idUsuario);
        $instance->idUsuario = $idUsuario;
        $instance->name = $name;
        $instance->email = $email;
        $instance->senha_crypt = $senha_crypt;
    }

    public function getId():?int
    {
        return $this->id;
    }
    public function setId($newId):void
    {
        $this->id = $newId;
    }
    public function getnameMedico():string
    {
        return $this->nameMedico;
    }
    public function setNameMedico($newnameMedico):void
    {
        $this->nameMedico = $newnameMedico;
    }
    public function getcrm():?int
    {
        return $this->crm;
    }
    public function setcrm($newCrm):void
    {
        $this->crm = $newCrm;
    }
    public function getIdUsuario():?int
    {
        return $this->idUsuario;
    }
    public function setIdUsuario($newIdUsuario):void
    {
        $this->idUsuario = $newIdUsuario;
    }
}