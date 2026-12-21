<?php
class Usuario
{
    protected ?int $idUsuario;
    protected string $name;
    protected string $sobrenome;
    protected string $email;
    protected ?string $senha_crypt;


    function __construct(
    ?int $id, 
    string $name, 
    string $sobrenome, 
    string $email, 
    ?string $senha_crypt)
    {
        $this->setId($id);
        $this->setId($name);
        $this->setsobrenome($sobrenome);
        $this->setEmail($email);
        $this->setPassword($senha_crypt);
    }

    public function getId():?int
    {
        return $this->idUsuario;
    }
    public function setId(?int $newId):void 
    {
        $this->idUsuario = $newId;
    }
    public function getName():string
    {
        return $this->name;
    }
    public function setName(string $newNome):void
    {
        $this->name = $newNome;
    }
    public function getsobrenome():string
    {
        return $this->sobrenome;
    }
    public function setsobrenome(string $newsobrenome):void
    {
        $this->sobrenome = $newsobrenome;
    }
    public function getEmail():string
    {
        return $this->email;
    }
    public function setEmail(string $newEmail):void
    {
        $this->email = $newEmail;
    }
    public function getPassword():string
    {
        return $this->senha_crypt;
    }
    public function setPassword(string $newPassword):void
    {
        $this->senha_crypt = $newPassword;
    }
}
// $joao = new Usuario("marcio", "11993940869", "marciocaldasvieira@outlook.com", "1234");

// var_dump($joao);
