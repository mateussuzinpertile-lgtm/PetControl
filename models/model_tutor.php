<?php
class Tutor
{
    private $id;
    private $nome;
    private $cpf;
    private $endereco;
    private $telefone;

    public function __construct($id=null,$nome=null,$cpf=null,$endereco=null,$telefone=null)
    {
        $this->id = $id;
        $this->nome = $nome;
        $this->cpf = $cpf;
        $this->endereco = $endereco;
        $this->telefone = $telefone;
    }

    public function getId(){
        return $this->id;
    }
    public function setId($id){
        $this->id = $id;
    }
    public function getNome(){
        return $this->nome;
    }
    public function setNome($nome){
        $this->nome = $nome;
    }
    public function getCpf(){
        return $this->cpf;
    }
    public function setCpf($cpf){
        $this->cpf = $cpf;
    }
    public function getEndereco(){
        return $this->endereco;
    }
    public function setEndereco($endereco){
        $this->endereco = $endereco;
    }
    public function getTelefone(){
        return $this->telefone;
    }
    public function setTelefone($telefone){
        $this->telefone = $telefone;
    }

    public function salvar($conn){
        if($this->id){

        }else{
            $stmt = $conn->prepare("INSERT INTO tutores (nome,
                                                        cpf,
                                                        endereco,
                                                        telefone)
                                            VALUES (?,?,?,?)");
            $stmt->bind_param("ssss",$this->nome,$this->cpf,$this->endereco,$this->telefone);
            $stmt->execute();
            $this->id = $stmt->insert_id;
        }
        return true;
    }

    public static function listar($conn){
        $stmt = $conn->prepare("SELECT * FROM tutores");
        $stmt->execute();
        $resultado = $stmt->get_result();

        $tutores = [];

        if($resultado && $resultado->num_rows > 0){
            while($linha = $resultado->fetch_assoc()){
                $tutor = new self($linha['id'],$linha['nome'],$linha['cpf'],$linha['endereco'],$linha['telefone']);
                $tutores[] = $tutor; 
            }
        }

        return $tutores;
    }

    public static function buscarPorId($conn, $id){
        $stmt = $conn->prepare("SELECT * FROM tutores WHERE id = ?");
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $resultado = $stmt->get_result();

        $tutores = [];

        if($resultado && $resultado->num_rows > 0){
            while($linha = $resultado->fetch_assoc()){
                $tutor = new self($linha['id'],$linha['nome'],$linha['cpf'],$linha['endereco'],$linha['telefone']);
                $tutores[] = $tutor; 
            }
        }

        return $tutores;
    }
    
    public function alterar($conn){
        $stmt = $conn->prepare("UPDATE tutores SET nome = ?,
                                                    cpf = ?,
                                                    endereco = ?,
                                                    telefone = ?
                                WHERE id = ?");
        $stmt->bind_param("ssssi",$this->nome,$this->cpf,$this->endereco,$this->telefone,$this->id);
        $stmt->execute();

        return true;
    }

    public function excluir($conn){
        $stmt = $conn->prepare("DELETE FROM tutores WHERE id = ?");
        $stmt->bind_param("i",$this->id);
        $stmt->execute();

        return true;
    }
    
}
?>