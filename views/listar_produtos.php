
<?php
    session_start();

    include_once '../models/model_produtos.php';
    include_once '../config.php';
    include_once('header.php');

    $produtos = Produto::listar($conn);
?>
    <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 main-content py-4">
        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pb-2 mb-3 border-bottom">
            <h1 class="h2">Produtos</h1>
        </div>
        <div class="row">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nome</th>
                        <th>Categoria</th>
                        <th>Descrição</th>
                        <th>Quantidade</th>
                        <th>Valor</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        foreach ($produtos as $produto){
                    ?>
                    <tr>
                        <td><?php echo $produto->getId(); ?></td>
                        <td><?php echo $produto->getNome(); ?></td>
                        <td><?php
                            $idCategoria = $produto->getIdCategoria();
                            $sql = $conn->prepare("SELECT * FROM categorias_produtos WHERE id = ?");
                            $sql->bind_param('i', $idCategoria);
                            $sql->execute();
                            $categoria = $sql->get_result()->fetch_assoc();
                            echo $categoria['nome'] ?? '';
                        ?></td>
                        <td><?php echo $produto->getDescricao(); ?></td>
                        <td><?php echo $produto->getEstoque(); ?></td>
                        <td><?php echo $produto->getValor(); ?></td>
                        <td><a href="../controllers/controller_produtos.php?id=<?php echo $produto->getId(); ?>" class="btn btn-success btn-sm">Editar</a></td>
                        <td><button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#exampleModal<?php echo $produto->getId(); ?>">Excluir</button>
                        <!-- Modal -->
                            <div class="modal fade" id="exampleModal<?php echo $produto->getId();?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                    <div class="modal-header">
                                        <h1 class="modal-title fs-5" id="exampleModalLabel">Mensagem Exclusão</h1>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        Deseja Excluir O produto <?php echo $produto->getNome(); ?> ?
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Não</button>
                                        <a href="../controllers/controller_produtos.php?excluir&id=<?php echo $produto->getId(); ?>" class="btn btn-danger btn-sm">Sim</a>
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
