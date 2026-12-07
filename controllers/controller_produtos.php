<?php
    session_start();

    include_once('../models/model_produtos.php');
    include_once('../config.php');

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
            $produto = new Produto();
            $produto->setIdCategoria(trim($_POST['categoria'] ?? 0));
            $produto->setNome(trim($_POST['nome'] ?? ''));
            $produto->setDescricao(trim($_POST['descricao'] ?? ''));
            $produto->setEstoque(trim($_POST['quantidade'] ?? 0));
            $produto->setValor(trim($_POST['valor'] ?? 0));

            $produto->salvar($conn);
            header("Location: ../views/listar_produtos.php");
            exit();
        case 'editar':
            $produto = new Produto();
            $produto->setId($_POST['id']);
            $produto->setIdCategoria(trim($_POST['categoria'] ?? 0));
            $produto->setNome(trim($_POST['nome'] ?? ''));
            $produto->setDescricao(trim($_POST['descricao'] ?? ''));
            $produto->setEstoque(trim($_POST['quantidade'] ?? 0));
            $produto->setValor(trim($_POST['valor'] ?? 0));

            $produto->alterar($conn);

            header("Location: ../views/listar_produtos.php");
            exit();
        case 'buscarPorId':
            $id = isset($_GET['id']) ? $_GET['id'] : null;
            header("Location: ../views/editar_produto.php?id=".$id);
            exit();
        case 'excluir':
            $produto = new Produto();
            $produto->setId($_GET['id']);

            $produto->excluir($conn);
            header("Location: ../views/listar_produtos.php");
            exit();
        default:
            header("Location: ../views/listar_produtos.php");
            exit();
    }
?>
