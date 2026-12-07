<?php
class Consulta
{
    private $id;
    private $idTutor;
    private $idPet;
    private $idVeterinario;
    private $descricao;
    private $dataConsulta;

    public function __construct($id=null,$idTutor=null,$idPet=null,$idVeterinario=null,$descricao=null,$dataConsulta=null)
    {
        $this->id = $id;
        $this->idTutor = $idTutor;
        $this->idPet = $idPet;
        $this->idVeterinario = $idVeterinario;
        $this->descricao = $descricao;
        $this->dataConsulta = $dataConsulta;
    }

    public function getId(){
        return $this->id;
    }
    public function setId($id){
        $this->id = $id;
    }
    public function getIdTutor(){
        return $this->idTutor;
    }
    public function setIdTutor($idTutor){
        $this->idTutor = $idTutor;
    }
    public function getIdPet(){
        return $this->idPet;
    }
    public function setIdPet($idPet){
        $this->idPet = $idPet;
    }
    public function getDescricao(){
        return $this->descricao;
    }
    public function setDescricao($descricao){
        $this->descricao = $descricao;
    }
    public function getDataConsulta(){
        return $this->dataConsulta;
    }
    public function setDataConsulta($dataConsulta){
        $this->dataConsulta = $dataConsulta;
    }
    public function getIdVeterinario(){
        return $this->idVeterinario;
    }
    public function setIdVeterinario($idVeterinario){
        $this->idVeterinario = $idVeterinario;
    }

    public function salvar($conn){
        if($this->id){

        }else{
            $stmt = $conn->prepare("INSERT INTO consultas (id_tutor,
                                                        id_pet,
                                                        id_veterinario,
                                                        descricao,
                                                        data_consulta)
                                            VALUES (?,?,?,?,NOW())");
            $stmt->bind_param("iiis",$this->idTutor,$this->idPet,$this->idVeterinario,$this->descricao);
            $stmt->execute();
            $this->id = $stmt->insert_id;
        }
        return true;
    }

    public static function listar($conn){
        $stmt = $conn->prepare("SELECT * FROM consultas");
        $stmt->execute();
        $resultado = $stmt->get_result();

        $consultas = [];

        if($resultado && $resultado->num_rows > 0){
            while($linha = $resultado->fetch_assoc()){
                $consulta = new self($linha['id'],$linha['id_tutor'],$linha['id_pet'],$linha['id_veterinario'],$linha['descricao'],$linha['data_consulta']);
                $consultas[] = $consulta; 
            }
        }

        return $consultas;
    }

    public static function buscarPorId($conn, $id){
        $stmt = $conn->prepare("SELECT * FROM consultas WHERE id = ?");
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $resultado = $stmt->get_result();

        $consultas = [];

        if($resultado && $resultado->num_rows > 0){
            while($linha = $resultado->fetch_assoc()){
                $consulta = new self($linha['id'],$linha['id_tutor'],$linha['id_pet'],$linha['id_veterinario'],$linha['descricao'],$linha['data_consulta']);
                $consultas[] = $consulta; 
            }
        }

        return $consultas;
    }

    public function alterar($conn){
        $stmt = $conn->prepare("UPDATE consultas SET id_tutor = ?,
                                                    id_pet = ?,
                                                    id_veterinario = ?,
                                                    descricao = ?
                                WHERE id = ?");
        $stmt->bind_param("iiisi",$this->idTutor,$this->idPet,$this->idVeterinario,$this->descricao,$this->id);
        $stmt->execute();

        return true;
    }

    public function excluir($conn){
        $stmt = $conn->prepare("DELETE FROM consultas WHERE id = ?");
        $stmt->bind_param("i",$this->id);
        $stmt->execute();

        return true;
    }
}
?>
