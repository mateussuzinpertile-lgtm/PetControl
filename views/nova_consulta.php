<?php
    include_once '../config.php';
    include_once('header.php');

    $resultado = $conn->query("SELECT * FROM tutores");
    $result = $conn->query("SELECT * FROM pets");
    $res = $conn->query("SELECT * FROM veterinarios");
?>
    <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 main-content py-4">
        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pb-2 mb-3 border-bottom">
            <h1 class="h2">Nova Consulta</h1>
        </div>
        <div class="row">
            <div class="col-2"></div>
            <div class="col-6">
                <form action="../controllers/controller_consulta.php" method="post">
                    <div class="mb-3">
                        <label for="formGroupExampleInput" class="form-label">Tutor</label>
                        <select id="inputState" class="form-select" name="tutor">
                        <?php 
                            while($tutores = $resultado->fetch_assoc()){
                        ?>
                            <option value="<?php echo $tutores['id']; ?>"><?php echo $tutores['nome']; ?></option>
                        <?php
                            }
                        ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="formGroupExampleInput2" class="form-label">Pet</label>
                        <select id="inputState" class="form-select" name="pet">
                        <?php 
                            while($pets = $result->fetch_assoc()){
                        ?>
                            <option value="<?php echo $pets['id']; ?>"><?php echo $pets['nome']; ?></option>
                        <?php
                            }
                        ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="formGroupExampleInput2" class="form-label">Veterinário</label>
                        <select id="inputState" class="form-select" name="veterinario">
                        <?php 
                            while($veterinarios = $res->fetch_assoc()){
                        ?>
                            <option value="<?php echo $veterinarios['id']; ?>"><?php echo $veterinarios['nome']; ?></option>
                        <?php
                            }
                        ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="formGroupExampleInput2" class="form-label">Descricao</label>
                        <textarea class="form-control" id="formGroupExampleInput2" name="descricao" rows="3" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Cadastrar</button>
                </form>
            </div>
            <div class="col"></div>
        </div>
    </main>
<?php
    include_once('footer.php');
?>