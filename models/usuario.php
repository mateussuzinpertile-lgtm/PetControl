<?php
class Usuario
{
    private $id;
    private $usuario;
    private $senha;

    public function __construct($id = null,$usuario = null,$senha = null)
    {
        $this->id = $id;
        $this->usuario = $usuario;
        $this->senha = $senha;
    }

    public function getId()
    {
        return $this->id;
    }

    public function getUsuario()
    {
        return $this->usuario;
    }

    public function getSenha()
    {
        return $this->senha;
    }

    public function autenticar($conn, $usuario, $senha)
    {
        $stmt = $conn->prepare("SELECT * FROM usuarios WHERE usuario = ?");
        $stmt->bind_param("s", $usuario);
        $stmt->execute();

        $resultado = $stmt->get_result();

        if($resultado->num_rows === 1) {
            $dados = $resultado->fetch_assoc();

            if((password_get_info($dados['senha'])['algo'] ?? null) !== null ? password_verify($senha, $dados['senha']) : hash_equals((string)$dados['senha'], (string)$senha)){ 
                $this->id = $dados['id'];
                $this->usuario = $dados['usuario'];
                $this->senha = $dados['senha'];
                return true;
            }
            return false;
        }
    }
}
?>