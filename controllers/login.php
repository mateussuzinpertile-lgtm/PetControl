<?php
    session_start();

    require_once '../config.php';
    require_once '../models/usuario.php';

    if(isset($_POST['usuario'])){
       $usuarioInformado = trim($_POST['usuario'] ?? '');
       $senhaInformada = trim($_POST['senha'] ?? '');

       $usuarioModel = new Usuario();

       if($usuarioModel->autenticar($conn, $usuarioInformado, $senhaInformada)){
        $_SESSION['user'] = $usuarioModel->getUsuario();
        
        header("Location: ../views/main.php");
        exit();
       }
    }else{
        header("Location: ../views/login.php");
        exit();
    }
    
?>