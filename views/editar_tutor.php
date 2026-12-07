<?php
    session_start();

    include_once '../config.php';
    include_once '../models/model_tutor.php';
    include_once('header.php');

    if(isset($_GET['id'])){
        $id = $_GET['id'];
        $tutores = Tutor::buscarPorId($conn, $id);
    }
    foreach($tutores as $tutor){
        $nome = $tutor->getNome();
        $cpf = $tutor->getCpf();
        $endereco = $tutor->getEndereco();
        $telefone = $tutor->getTelefone();
    }
?>
    <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 main-content py-4">
        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pb-2 mb-3 border-bottom">
            <h1 class="h2">Editar Tutor</h1>
        </div>
        <div class="row">
             <div class="col-2"></div>
            <div class="col-6">
                <form action="../controllers/controller_tutor.php" method="post">
                    <input type="hidden" value="<?php echo $id; ?>" name="id">
                    <div class="mb-3">
                        <label for="formGroupExampleInput" class="form-label">Nome</label>
                        <input type="text" class="form-control" id="formGroupExampleInput" name="nome" value="<?php echo $nome; ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="formGroupExampleInput2" class="form-label">CPF</label>
                        <input type="text" class="form-control" id="formGroupExampleInput2" name="cpf" value="<?php echo $cpf; ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="formGroupExampleInput2" class="form-label">Endereço</label>
                        <input type="text" class="form-control" id="formGroupExampleInput2" name="endereco" value="<?php echo $endereco; ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="formGroupExampleInput2" class="form-label">Telefone</label>
                        <input type="text" class="form-control" id="formGroupExampleInput2" name="telefone" value="<?php echo $telefone; ?>" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Salvar</button>
                </form>
            </div>
            <div class="col"></div>
        </div>
    </main>
<?php
    include_once('footer.php');
?>