<?php
class Pet {
    private $id;
    private $tipo;
    private $nome;
    private $raca;
    private $tutor;
    private $peso;
    private $tamanho;
    private $cor;

    public function __construct($id=null,$tipo=null,$nome=null,$raca=null,$tutor=null,$peso=null,$tamanho=null,$cor=null){
        $this->id = $id;
        $this->tipo = $tipo;
        $this->nome = $nome;
        $this->raca = $raca;
        $this->tutor = $tutor;
        $this->peso = $peso;
        $this->tamanho = $tamanho;
        $this->cor = $cor;
    }

    public function getId(){
        return $this->id;
    }

    public function setId($id){
        $this->id = $id;
    }

    public function getTipo(){
        return $this->tipo;
    }

    public function setTipo($tipo){
        $this->tipo = $tipo;
    }

    public function getTutor(){
        return $this->tutor;
    }

    public function setTutor($tutor){
        $this->tutor = $tutor;
    }

    public function getNome(){
        return $this->nome;
    }

    public function setNome($nome){
        $this->nome = $nome;
    }

    public function getRaca(){
        return $this->raca;
    }

    public function setRaca($raca){
        $this->raca = $raca;
    }

    // Atributo: peso
    public function getPeso(){
        return $this->peso;
    }

    public function setPeso($peso){
        $this->peso = $peso;
    }

    // Atributo: tamanho
    public function getTamanho(){
        return $this->tamanho;
    }

    public function setTamanho($tamanho){
        $this->tamanho = $tamanho;
    }

    // Atributo: cor
    public function getCor(){
        return $this->cor;
    }

    public function setCor($cor){
        $this->cor = $cor;
    }

    public function salvar($conn){
        if($this->id){

        }else{
            $stmt = $conn->prepare("INSERT INTO pets (id_tipo,
                                                        id_tutor,
                                                        nome,
                                                        raca,
                                                        peso,
                                                        tamanho,
                                                        cor)
                                                    VALUES(?,?,?,?,?,?,?)");
            $stmt->bind_param("iissdds",$this->tipo,$this->tutor,$this->nome,$this->raca,$this->peso,$this->tamanho,$this->cor);
            $stmt->execute();
            $this->id = $stmt->insert_id;
        }
        return true;
    }

    public static function listar($conn){
        $stmt = $conn->prepare("SELECT * FROM pets");
        $stmt->execute();
        $resultado = $stmt->get_result();

        $pets = [];

        if($resultado && $resultado->num_rows > 0){
            while($linha = $resultado->fetch_assoc()){
                $pet = new self($linha['id'],
                                $linha['id_tipo'],
                                $linha['nome'],
                                $linha['raca'],
                                $linha['id_tutor'],
                                $linha['peso'],
                                $linha['tamanho'],
                                $linha['cor']);
                $pets[] = $pet;
            }
        }

        return $pets;
    }

    public static function buscarPorId($conn, $id){
        $stmt = $conn->prepare("SELECT * FROM pets WHERE id = ?");
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $resultado = $stmt->get_result();

        $pets = [];

        if($resultado && $resultado->num_rows > 0){
            while($linha = $resultado->fetch_assoc()){
                $pet = new self($linha['id'],
                                $linha['id_tipo'],
                                $linha['nome'],
                                $linha['raca'],
                                $linha['id_tutor'],
                                $linha['peso'],
                                $linha['tamanho'],
                                $linha['cor']);
                $pets[] = $pet;
            }
        }

        return $pets;
    }

    public function alterar($conn){
        $stmt = $conn->prepare("UPDATE pets SET id_tipo = ?,
                                                id_tutor = ?,
                                                nome = ?,
                                                raca = ?,
                                                peso = ?,
                                                tamanho = ?,
                                                cor = ?
                                WHERE id = ?");
        $stmt->bind_param("iissddsi",$this->tipo,$this->tutor,$this->nome,$this->raca,$this->peso,$this->tamanho,$this->cor,$this->id);
        $stmt->execute();

        return true;
    }

    public function excluir($conn){
        $stmt = $conn->prepare("DELETE FROM pets WHERE id = ?");
        $stmt->bind_param("i",$this->id);
        $stmt->execute();

        return true;
    }
}
?>
