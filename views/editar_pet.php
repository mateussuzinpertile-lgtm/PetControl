<?php
    session_start();

    include_once '../config.php';
    include_once '../models/model_pet.php';
    include_once('header.php');

    $pets = [];
    if(isset($_GET['id'])){
        $id = $_GET['id'];
        $pets = Pet::buscarPorId($conn, $id);
    }
    foreach($pets as $pet){
        $idTipo = $pet->getTipo();
        $idTutor = $pet->getTutor();
        $nome = $pet->getNome();
        $raca = $pet->getRaca();
        $peso = $pet->getPeso();
        $tamanho = $pet->getTamanho();
        $cor = $pet->getCor();
    }

    $resultado = $conn->query("SELECT * FROM tipos_pet");
    $result = $conn->query("SELECT * FROM tutores");
?>
    <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 main-content py-4">
        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pb-2 mb-3 border-bottom">
            <h1 class="h2">Editar Pet</h1>
        </div>
        <div class="row">
            <div class="col-2"></div>
            <div class="col-6">
                <form action="../controllers/controller_pet.php" method="post">
                    <input type="hidden" value="<?php echo $id; ?>" name="id">
                    <div class="mb-3">
                        <label for="inputState" class="form-label">Tipo</label>
                        <select id="inputState" class="form-select" name="tipo">
                        <?php
                            while($tipos = $resultado->fetch_assoc()){
                        ?>
                            <option value="<?php echo $tipos['id']; ?>" <?php echo ($tipos['id'] == $idTipo) ? 'selected' : ''; ?>><?php echo $tipos['nome']; ?></option>
                        <?php
                            }
                        ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="formGroupExampleInput" class="form-label">Nome</label>
                        <input type="text" class="form-control" id="formGroupExampleInput" name="nome" value="<?php echo $nome; ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="formGroupExampleInput2" class="form-label">Raça</label>
                        <input type="text" class="form-control" id="formGroupExampleInput2" name="raca" value="<?php echo $raca; ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="inputState2" class="form-label">Tutor</label>
                        <select id="inputState2" class="form-select" name="tutor">
                            <?php
                            while($tutores = $result->fetch_assoc()){
                                $selecionado = ($tutores['id'] == $idTutor) ? 'selected' : '';
                                echo '<option value="'.$tutores['id'].'" '.$selecionado.'>'.$tutores['nome'].'</option>';
                            }
                            ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="formGroupExampleInput2" class="form-label">Peso</label>
                        <input type="number" step="any" class="form-control" id="formGroupExampleInput2" name="peso" value="<?php echo $peso; ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="formGroupExampleInput2" class="form-label">Tamanho</label>
                        <input type="number" step="any" class="form-control" id="formGroupExampleInput2" name="tamanho" value="<?php echo $tamanho; ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="formGroupExampleInput2" class="form-label">Cor</label>
                        <input type="text" class="form-control" id="formGroupExampleInput2" name="cor" value="<?php echo $cor; ?>" required>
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
