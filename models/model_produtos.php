<?php
class Produto {
    private $id;
    private $idCategoria;
    private $nome;
    private $descricao;
    private $estoque;
    private $valor;

    public function __construct($id=null,$idCategoria=null,$nome=null,$descricao=null,$estoque=null,$valor=null){
        $this->id = $id;
        $this->idCategoria = $idCategoria;
        $this->nome = $nome;
        $this->descricao = $descricao;
        $this->estoque = $estoque;
        $this->valor = $valor;
    }

    public function getId(){
        return $this->id;
    }
    public function setId($id){
        $this->id = $id;
    }
    public function getIdCategoria(){
        return $this->idCategoria;
    }
    public function setIdCategoria($idCategoria){
        $this->idCategoria = $idCategoria;
    }
    public function getNome(){
        return $this->nome;
    }
    public function setNome($nome){
        $this->nome = $nome;
    }

    public function getDescricao(){
        return $this->descricao;
    }
    public function setDescricao($descricao){
        $this->descricao = $descricao;
    }

    public function getEstoque(){
        return $this->estoque;
    }
    public function setEstoque($estoque){
        $this->estoque = $estoque;
    }
    
    public function getValor(){
        return $this->valor;
    }
    public function setValor($valor){
        $this->valor = $valor;
    }

    // Salvar
    public function salvar($conn){
        if($this->id){

        }else{
            $stmt = $conn->prepare("INSERT INTO produtos (id_categoria,
                                                        nome,
                                                        descricao,
                                                        estoque,
                                                        valor)
                                            VALUES (?,?,?,?,?)");
            $stmt->bind_param("issdd",$this->idCategoria,$this->nome,$this->descricao,$this->estoque,$this->valor);
            $stmt->execute();
            $this->id = $stmt->insert_id;
        }
        return true;
    }
    
    // Listar 
    public static function listar($conn){
        $stmt = $conn->prepare("SELECT * FROM produtos");
        $stmt->execute();
        $resultado = $stmt->get_result();

        $produtos = [];

        if($resultado && $resultado->num_rows > 0){
            while($linha = $resultado->fetch_assoc()){
                $produto = new self($linha['id'],$linha['id_categoria'],$linha['nome'],$linha['descricao'],$linha['estoque'],$linha['valor']);
                $produtos[] = $produto; 
            }
        }

        return $produtos;
    }

    // Busca
     public static function buscarPorId($conn, $id){
        $stmt = $conn->prepare("SELECT * FROM produtos WHERE id = ?");
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $resultado = $stmt->get_result();

        $produtos = [];

        if($resultado && $resultado->num_rows > 0){
            while($linha = $resultado->fetch_assoc()){
                 $produto = new self($linha['id'],$linha['id_categoria'],$linha['nome'],$linha['descricao'],$linha['estoque'],$linha['valor']);
                $produtos[] = $produto; 
            }
        }

        return $produtos;
    }
    public function alterar($conn){
        $stmt = $conn->prepare("UPDATE produtos SET id_categoria = ?,
                                                    nome = ?,
                                                    descricao = ?,
                                                    estoque = ?,
                                                    valor = ?
                                WHERE id = ?");
        $stmt->bind_param("issddi",$this->idCategoria,$this->nome,$this->descricao,$this->estoque,$this->valor,$this->id);
        $stmt->execute();

        return true;
    }

    public function excluir($conn){
        $stmt = $conn->prepare("DELETE FROM produtos WHERE id = ?");
        $stmt->bind_param("i",$this->id);
        $stmt->execute();

        return true;
    }
}
?>