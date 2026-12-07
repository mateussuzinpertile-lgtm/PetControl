<?php
    session_start();

    require_once '../models/model_tutor.php';
    require_once '../config.php';

    $acao = '';

    if(isset($_POST['id']) && isset($_POST['nome'])){
        $acao = 'editar';
    }else if(isset($_POST['nome'])){
        $acao = 'salvar';
    }

    if(isset($_GET['id']) && isset($_GET['excluir'])){
        $acao = 'excluir';
    }else if(isset($_GET['id'])){
        $acao = 'buscarPorId';
    }

    switch($acao){
        case 'salvar':
            $tutor = new Tutor();
            $tutor->setNome(trim($_POST['nome'] ?? ''));
            $tutor->setCpf(trim($_POST['cpf'] ?? ''));
            $tutor->setEndereco(trim($_POST['endereco'] ?? ''));
            $tutor->setTelefone(trim($_POST['telefone'] ?? ''));

            $tutor->salvar($conn);
            header("Location: ../views/listar_tutores.php");
            exit();
        case 'editar':
            $tutor = new Tutor();
            $tutor->setId($_POST['id']);
            $tutor->setNome(trim($_POST['nome'] ?? ''));
            $tutor->setCpf(trim($_POST['cpf'] ?? ''));
            $tutor->setEndereco(trim($_POST['endereco'] ?? ''));
            $tutor->setTelefone(trim($_POST['telefone'] ?? ''));

            $tutor->alterar($conn);

            header("Location: ../views/listar_tutores.php");
            exit();
        case 'buscarPorId':
            $id = isset($_GET['id']) ? $_GET['id'] : null;
            header("Location: ../views/editar_tutor.php?id=".$id);
            exit();
        case 'excluir':
            $id = $_GET['id'];
            $tutor = new Tutor();
            $tutor->setId($_GET['id']);

            $tutor->excluir($conn);
            header("Location: ../views/listar_tutores.php");
            exit();
    }

    
?>