<?php
    session_start();

    include_once '../models/model_pet.php';
    include_once '../models/model_tutor.php';
    include_once '../config.php';
    include_once('header.php');

    $pets = Pet::listar($conn);
?>
    <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 main-content py-4">
        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pb-2 mb-3 border-bottom">
            <h1 class="h2">Pets</h1>
        </div>
        <div class="row">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nome</th>
                        <th>Tipo</th>
                        <th>Raça</th>
                        <th>Tutor</th>
                        <th>Peso</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        foreach ($pets as $pet){
                            $idTipo = $pet->getTipo();
                            $sql = $conn->prepare("SELECT * FROM tipos_pet WHERE id = ?");
                            $sql->bind_param('i', $idTipo);
                            $sql->execute();
                            $resultado = $sql->get_result();
                            $tipo = $resultado->fetch_assoc();

                            $nomeTutor = '';
                            foreach (Tutor::buscarPorId($conn, $pet->getTutor()) as $tutor){
                                $nomeTutor = $tutor->getNome();
                            }
                    ?>
                    <tr>
                        <td><?php echo $pet->getId(); ?></td>
                        <td><?php echo $pet->getNome(); ?></td>
                        <td><?php echo $tipo['nome'] ?? ''; ?></td>
                        <td><?php echo $pet->getRaca(); ?></td>
                        <td><?php echo $nomeTutor; ?></td>
                        <td><?php echo $pet->getPeso(); ?></td>
                        <td><a href="../controllers/controller_pet.php?id=<?php echo $pet->getId(); ?>" class="btn btn-success btn-sm">Editar</a></td>
                        <td><button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#exampleModal<?php echo $pet->getId(); ?>">Excluir</button>
                            <!-- Modal -->
                            <div class="modal fade" id="exampleModal<?php echo $pet->getId();?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                    <div class="modal-header">
                                        <h1 class="modal-title fs-5" id="exampleModalLabel">Mensagem Exclusão</h1>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        Deseja Excluir O pet <?php echo $pet->getNome(); ?> ?
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Não</button>
                                        <a href="../controllers/controller_pet.php?excluir&id=<?php echo $pet->getId(); ?>" class="btn btn-danger btn-sm">Sim</a></td>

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
