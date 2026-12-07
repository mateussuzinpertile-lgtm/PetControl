<?php
    session_start();

    if(isset($_POST['usuario']) && isset($_POST['senha'])) {
        $usuario = trim($_POST['usuario'] ?? '');
        $senha = trim($_POST['senha'] ?? '');

        // Aqui você pode adicionar a lógica de autenticação, como verificar o usuário e senha no banco de dados
        if($usuario === 'lucas' && $senha === '123') {
            $_SESSION['login'] = $usuario;
            header("Location: ../views/home.php");
            exit();
        } else {
            echo "Usuário ou senha inválidos.";
        }
    } else {
        echo "Por favor, preencha todos os campos.";
    }

    if(isset($_GET['logout'])) {
        session_destroy();
        header("Location: ../views/login.php");
        exit();
    }
?>