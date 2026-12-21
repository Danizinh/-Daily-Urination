<?php

class Reset
{
    private ?int $id;
    private ?int $code;
    private ?string $email;

    function __construct(
       ?int $id, 
       ?int $code,
       string $email)
    {
        $this->setId($id);
        $this->setCode($code);
        $this->setEmail($email);
    }

    public function getId():?int
    {
        return $this->id;
    }
    public function setId(?int $newId):void
    {
        $this->email = $newId;
    }
    public function getcode():?int
    {
        return $this->code;
    }
    public function setCode(?int $newCode):void
    {
        $this->code = $newCode;
    }

    public function getEmail():string
    {
        return $this->email;
    }
    public function setEmail(string $new_email):void
    {
        $this->email = $new_email;
    }
}
