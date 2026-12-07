<?php
    session_start();

    include_once '../config.php';
    include_once '../models/model_consulta.php';
    include_once '../models/model_tutor.php';
    include_once '../models/model_pet.php';
    include_once('header.php');

    $consultas = Consulta::listar($conn);
    $tutores = Tutor::listar($conn);
    $pets = Pet::listar($conn);

?>
    <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 main-content py-4">
        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pb-2 mb-3 border-bottom">
            <h1 class="h2">Consultas</h1>
        </div>
        <div class="row">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Descrição</th>
                        <th>Data da Consulta</th>
                        <th>Tutor</th>
                        <th>Pet</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        foreach ($consultas as $consulta){
                    ?>
                    <tr>
                        <td><?php echo $consulta->getId(); ?></td>
                        <td><?php echo $consulta->getDescricao(); ?></td>
                        <td><?php echo $consulta->getDataConsulta(); ?></td>
                        <td><?php foreach ($tutores as $tutor){ if($tutor->getId() == $consulta->getIdTutor()){ echo $tutor->getNome(); } } ?></td>
                        <td><?php foreach ($pets as $pet){ if($pet->getId() == $consulta->getIdPet()){ echo $pet->getNome(); } } ?></td>
                        <td><a href="../controllers/controller_consulta.php?id=<?php echo $consulta->getId(); ?>" class="btn btn-success btn-sm">Editar</a></td>
                        <td><button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#exampleModal<?php echo $consulta->getId(); ?>">Excluir</button>
                            <!-- Modal -->
                            <div class="modal fade" id="exampleModal<?php echo $consulta->getId();?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                    <div class="modal-header">
                                        <h1 class="modal-title fs-5" id="exampleModalLabel">Mensagem Exclusão</h1>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        Deseja Excluir a consulta <?php echo $consulta->getId(); ?> ?
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Não</button>
                                        <a href="../controllers/controller_consulta.php?excluir&id=<?php echo $consulta->getId(); ?>" class="btn btn-danger btn-sm">Sim</a></td>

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
