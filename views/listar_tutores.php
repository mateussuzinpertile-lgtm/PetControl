<?php
    session_start();

    include_once '../config.php';
    include_once '../models/model_tutor.php';
    include_once('header.php');

    $tutores = Tutor::listar($conn);
?>
    <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 main-content py-4">
        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pb-2 mb-3 border-bottom">
            <h1 class="h2">Tutores</h1>
        </div>
        <div class="row">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nome</th>
                        <th>CPF</th>
                        <th>Endereço</th>
                        <th>Telefone</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        foreach ($tutores as $tutor){
                    ?>
                    <tr>
                        <td><?php echo $tutor->getId(); ?></td>
                        <td><?php echo $tutor->getNome(); ?></td>
                        <td><?php echo $tutor->getCpf(); ?></td>
                        <td><?php echo $tutor->getEndereco(); ?></td>
                        <td><?php echo $tutor->getTelefone(); ?></td>
                        <td><a href="../controllers/controller_tutor.php?id=<?php echo $tutor->getId(); ?>" class="btn btn-success btn-sm">Editar</a></td>
                        <td><button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#exampleModal<?php echo $tutor->getId(); ?>">Excluir</button>
                            <!-- Modal -->
                            <div class="modal fade" id="exampleModal<?php echo $tutor->getId();?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                    <div class="modal-header">
                                        <h1 class="modal-title fs-5" id="exampleModalLabel">Mensagem Exclusão</h1>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        Deseja Excluir O tutor <?php echo $tutor->getNome(); ?> ?
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Não</button>
                                        <a href="../controllers/controller_tutor.php?excluir&id=<?php echo $tutor->getId(); ?>" class="btn btn-danger btn-sm">Sim</a></td>
                                        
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