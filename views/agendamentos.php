<?php
    session_start();

    include_once '../config.php';
    include_once '../models/model_agendamento.php';
    include_once '../models/model_pet.php';
    include_once '../models/model_tutor.php';
    include_once('header.php');

    $agendamentos = Agendamento::listar($conn);
    $pets = Pet::listar($conn);
    $tutores = Tutor::listar($conn);
?>
    <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 main-content py-4">
        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pb-2 mb-3 border-bottom">
            <h1 class="h2">Agendamentos</h1>
        </div>
        <div class="row">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Pet</th>
                        <th>Tutor</th>
                        <th>Serviço</th>
                        <th>Data e Hora</th>
                        <th>Duração</th>
                        <th>Observações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        foreach ($agendamentos as $agendamento){
                    ?>
                    <tr>
                        <td><?php echo $agendamento->getId(); ?></td>
                        <td><?php foreach ($pets as $pet){ if($pet->getId() == $agendamento->getIdPet()){ echo $pet->getNome(); } } ?></td>
                        <td><?php foreach ($tutores as $tutor){ if($tutor->getId() == $agendamento->getIdTutor()){ echo $tutor->getNome(); } } ?></td>
                        <td><?php echo $agendamento->getServico(); ?></td>
                        <td><?php echo $agendamento->getDataHora() ? date('d/m/Y H:i', strtotime($agendamento->getDataHora())) : ''; ?></td>
                        <td><?php echo $agendamento->getDuracao(); ?> min</td>
                        <td><?php echo $agendamento->getObs(); ?></td>
                        <td><a href="../controllers/controller_agendamento.php?id=<?php echo $agendamento->getId(); ?>" class="btn btn-success btn-sm">Editar</a></td>
                        <td><button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#exampleModal<?php echo $agendamento->getId(); ?>">Excluir</button>
                            <!-- Modal -->
                            <div class="modal fade" id="exampleModal<?php echo $agendamento->getId();?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                    <div class="modal-header">
                                        <h1 class="modal-title fs-5" id="exampleModalLabel">Mensagem Exclusão</h1>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        Deseja Excluir o agendamento <?php echo $agendamento->getId(); ?> ?
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Não</button>
                                        <a href="../controllers/controller_agendamento.php?excluir&id=<?php echo $agendamento->getId(); ?>" class="btn btn-danger btn-sm">Sim</a></td>

                                    </div>
                                    </div>
                            </div>
                        </div>
                        </td>
                    </tr>
                    <?php
                        }
                    ?>
                </tbody>
            </table>
        </div>
    </main>
<?php
    include_once('footer.php');
?>
