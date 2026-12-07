<?php
    session_start();

    include_once('../models/model_consulta.php');
    include_once('../config.php');

    $acao = '';

    if(isset($_POST['id']) && isset($_POST['descricao'])){
        $acao = 'editar';
    }else if(isset($_POST['descricao'])){
        $acao = 'salvar';
    }

    if(isset($_GET['id']) && isset($_GET['excluir'])){
        $acao = 'excluir';
    }else if(isset($_GET['id'])){
        $acao = 'buscarPorId';
    }

    switch($acao){
        case 'salvar':
            $consulta = new Consulta();
            $consulta->setIdTutor(trim($_POST['tutor'] ?? 0));
            $consulta->setIdPet(trim($_POST['pet'] ?? 0));
            $consulta->setIdVeterinario(trim($_POST['veterinario'] ?? 0));
            $consulta->setDescricao(trim($_POST['descricao'] ?? ''));

            $consulta->salvar($conn);
            header("Location: ../views/listar_consultas.php");
            exit();
        case 'editar':
            $consulta = new Consulta();
            $consulta->setId($_POST['id']);
            $consulta->setIdTutor(trim($_POST['tutor'] ?? 0));
            $consulta->setIdPet(trim($_POST['pet'] ?? 0));
            $consulta->setIdVeterinario(trim($_POST['veterinario'] ?? 0));
            $consulta->setDescricao(trim($_POST['descricao'] ?? ''));

            $consulta->alterar($conn);

            header("Location: ../views/listar_consultas.php");
            exit();
        case 'buscarPorId':
            $id = isset($_GET['id']) ? $_GET['id'] : null;
            header("Location: ../views/editar_consulta.php?id=".$id);
            exit();
        case 'excluir':
            $consulta = new Consulta();
            $consulta->setId($_GET['id']);

            $consulta->excluir($conn);
            header("Location: ../views/listar_consultas.php");
            exit();
    }
?>
