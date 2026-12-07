<?php
    session_start();

    require_once '../models/model_pet.php';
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
            $pet = new Pet();
            $pet->setTipo(trim($_POST['tipo'] ?? 0));
            $pet->setTutor(trim($_POST['tutor'] ?? 0));
            $pet->setNome(trim($_POST['nome'] ?? ''));
            $pet->setRaca(trim($_POST['raca'] ?? ''));
            $pet->setPeso(trim($_POST['peso'] ?? 0.0));
            $pet->setTamanho(trim($_POST['tamanho'] ?? 0.0));
            $pet->setCor(trim($_POST['cor'] ?? ''));

            $pet->salvar($conn);
            header("Location: ../views/listar_pets.php");
            exit();
        case 'editar':
            $pet = new Pet();
            $pet->setId($_POST['id']);
            $pet->setTipo(trim($_POST['tipo'] ?? 0));
            $pet->setTutor(trim($_POST['tutor'] ?? 0));
            $pet->setNome(trim($_POST['nome'] ?? ''));
            $pet->setRaca(trim($_POST['raca'] ?? ''));
            $pet->setPeso(trim($_POST['peso'] ?? 0.0));
            $pet->setTamanho(trim($_POST['tamanho'] ?? 0.0));
            $pet->setCor(trim($_POST['cor'] ?? ''));

            $pet->alterar($conn);

            header("Location: ../views/listar_pets.php");
            exit();
        case 'buscarPorId':
            $id = isset($_GET['id']) ? $_GET['id'] : null;
            header("Location: ../views/editar_pet.php?id=".$id);
            exit();
        case 'excluir':
            $pet = new Pet();
            $pet->setId($_GET['id']);

            $pet->excluir($conn);
            header("Location: ../views/listar_pets.php");
            exit();
    }
?>
