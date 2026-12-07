<?php
    session_start();

    require_once '../config.php';
    require_once '../models/model_agendamento.php';

    header('Content-Type: application/json; charset=utf-8');

    // Nomes de pets, tutores e veterinários indexados pelo id
    $nomes = ['pets' => [], 'tutores' => [], 'veterinarios' => []];
    foreach($nomes as $tabela => $vazio){
        $resultado = $conn->query("SELECT id, nome FROM ".$tabela);
        while($resultado && $linha = $resultado->fetch_assoc()){
            $nomes[$tabela][$linha['id']] = $linha['nome'];
        }
    }

    $eventos = [];

    foreach(Agendamento::listar($conn) as $agendamento){
        // agendamentos sem data não têm onde aparecer no calendário
        if(!$agendamento->getDataHora()){
            continue;
        }
        $inicio = $agendamento->getDataHora();
        $pet = $nomes['pets'][$agendamento->getIdPet()] ?? '';

        $eventos[] = [
            'id' => $agendamento->getId(),
            'title' => $agendamento->getServico().' - '.$pet,
            'start' => str_replace(' ', 'T', $inicio),
            'end' => date('Y-m-d\TH:i:s', strtotime($inicio.' +'.(int)$agendamento->getDuracao().' minutes')),
            'color' => '#0d6efd',
            'textColor' => '#ffffff',
            'extendedProps' => [
                'pet' => $pet,
                'tutor' => $nomes['tutores'][$agendamento->getIdTutor()] ?? '',
                'veterinario' => $nomes['veterinarios'][$agendamento->getIdVeterinario()] ?? '',
                'servico' => $agendamento->getServico(),
                'observacoes' => $agendamento->getObs()
            ]
        ];
    }

    echo json_encode($eventos);
?>
