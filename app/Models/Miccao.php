<?php
require_once dirname(__DIR__, 3) . "/global/src/models/Paciente.php";
class Miccao extends Paciente
{
    private string $urgencia;
    private ?string $horario;
    private string $volume_Urinado;
    private ?int $idPaciente;
    private string $tipo;

    function __construct(
    string $urgencia,  
    ?string $horario, 
    string $volume_Urinado, 
    ?int $idPaciente,
    string $tipo
    )
    {
        
        $this->setUrgencia($urgencia);
        $this->setHorario($horario);
        $this->setvolumeUrinado($volume_Urinado);
        $this->setidPaciente($idPaciente);
        $this->setTipo($tipo);
    }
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
    ) {

        $instance = new self(
            $urgencia, 
            $horario, 
            $volume_Urinado, 
            $idPaciente,
            $tipo);

        $instance->$aniversario = $aniversario;
        $instance->$tel = $tel;
        $instance->$CEP = $CEP;
        $instance->$endereco = $endereco;
        $instance->$bairro = $bairro;
        $instance->$cidade = $cidade;
        $instance->$cidade = $cidade;
        $instance->$pais = $pais;
        $instance->$estado = $estado;
        $instance->$genero = $genero;
        $instance->$CPF = $CPF;
        $instance->$idMedico = $idMedico;
        $instance->$id_usuario = $id_usuario;
    }

    public function getTipo():string
    {
        return $this->tipo;
    }

    public function setTipo(string $tipo): void
    {
        $this->tipo = $tipo;
    }

    public function getUrgencia():string 
    {
        return $this->urgencia;
    }
    public function setUrgencia(string $newUrgencia):void
    {
        $this->urgencia = $newUrgencia;
    }
        public function getHorario():?string 
    {
        return $this->horario;
    }

    public function setHorario(?string $newHorario):void
    {
        $this->horario = $newHorario;
    }
    

    public function getvolumeUrinado():string
    {
        return $this->volume_Urinado;
    }
    public function setvolumeUrinado(string $newvolumeUrinado):void
    {
        $this->volume_Urinado = $newvolumeUrinado;
    }

    public function getidPaciente():?int
    {
        return $this->idPaciente;
    }
    public function setidPaciente($newidPaciente):void
    {
        $this->idPaciente = $newidPaciente;
    }
}