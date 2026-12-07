<?php
    session_start();

    require_once '../models/model_agendamento.php';
    require_once '../config.php';

    $acao = '';

    // O input datetime-local envia "2026-12-03T09:00"; o MySQL espera "2026-12-03 09:00:00"
    function formatarDataHora($valor){
        $valor = str_replace('T', ' ', trim($valor));
        if(strlen($valor) == 16){
            $valor .= ':00';
        }
        return $valor;
    }

    if(isset($_POST['id']) && isset($_POST['servico'])){
        $acao = 'editar';
    }else if(isset($_POST['servico'])){
        $acao = 'salvar';
    }

    if(isset($_GET['id']) && isset($_GET['excluir'])){
        $acao = 'excluir';
    }else if(isset($_GET['id'])){
        $acao = 'buscarPorId';
    }

    switch($acao){
        case 'salvar':
            $agendamento = new Agendamento();
            $agendamento->setIdPet(trim($_POST['pet'] ?? 0));
            $agendamento->setIdTutor(trim($_POST['tutor'] ?? 0));
            $agendamento->setIdVeterinario(trim($_POST['veterinario'] ?? 0));
            $agendamento->setServico(trim($_POST['servico'] ?? ''));
            $agendamento->setDataHora(formatarDataHora($_POST['data_hora'] ?? ''));
            $agendamento->setDuracao(trim($_POST['duracao'] ?? 60));
            $agendamento->setObs(trim($_POST['observacoes'] ?? ''));

            $agendamento->salvar($conn);
            header("Location: ../views/agendamentos.php");
            exit();
        case 'editar':
            $agendamento = new Agendamento();
            $agendamento->setId($_POST['id']);
            $agendamento->setIdPet(trim($_POST['pet'] ?? 0));
            $agendamento->setIdTutor(trim($_POST['tutor'] ?? 0));
            $agendamento->setIdVeterinario(trim($_POST['veterinario'] ?? 0));
            $agendamento->setServico(trim($_POST['servico'] ?? ''));
            $agendamento->setDataHora(formatarDataHora($_POST['data_hora'] ?? ''));
            $agendamento->setDuracao(trim($_POST['duracao'] ?? 60));
            $agendamento->setObs(trim($_POST['observacoes'] ?? ''));

            $agendamento->alterar($conn);

            header("Location: ../views/agendamentos.php");
            exit();
        case 'buscarPorId':
            $id = isset($_GET['id']) ? $_GET['id'] : null;
            header("Location: ../views/editar_agendamento.php?id=".$id);
            exit();
        case 'excluir':
            $agendamento = new Agendamento();
            $agendamento->setId($_GET['id']);

            $agendamento->excluir($conn);
            header("Location: ../views/agendamentos.php");
            exit();
    }
?>
