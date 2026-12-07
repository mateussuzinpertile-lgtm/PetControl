<?php
    session_start();

    include_once '../config.php';
    include_once '../models/model_agendamento.php';
    include_once('header.php');

    $agendamentos = [];
    if(isset($_GET['id'])){
        $id = $_GET['id'];
        $agendamentos = Agendamento::buscarPorId($conn, $id);
    }
    foreach($agendamentos as $agendamento){
        $idPet = $agendamento->getIdPet();
        $idTutor = $agendamento->getIdTutor();
        $idVeterinario = $agendamento->getIdVeterinario();
        $servico = $agendamento->getServico();
        $dataHora = str_replace(' ', 'T', substr($agendamento->getDataHora(), 0, 16));
        $duracao = $agendamento->getDuracao();
        $obs = $agendamento->getObs();
    }

    $resultadoPets = $conn->query("SELECT * FROM pets");
    $resultadoTutores = $conn->query("SELECT * FROM tutores");
    $resultadoVeterinarios = $conn->query("SELECT * FROM veterinarios");

    $servicos = ['Banho & Tosa', 'Apenas Banho', 'Tosa Higiênica', 'Consulta Veterinária'];
    $duracoes = [30 => '30 min', 60 => '1 hora', 90 => '1h 30min', 120 => '2 horas'];
?>
    <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 main-content py-4">
        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pb-2 mb-3 border-bottom">
            <h1 class="h2">Editar Agendamento</h1>
        </div>
        <div class="row">
            <div class="col-2"></div>
            <div class="col-6">
                <form action="../controllers/controller_agendamento.php" method="post">
                    <input type="hidden" value="<?php echo $id; ?>" name="id">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Pet *</label>
                            <select name="pet" class="form-select" required>
                                <?php while($pets = $resultadoPets->fetch_assoc()){ ?>
                                    <option value="<?php echo $pets['id']; ?>" <?php echo ($pets['id'] == $idPet) ? 'selected' : ''; ?>><?php echo $pets['nome']; ?></option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tutor *</label>
                            <select name="tutor" class="form-select" required>
                                <?php while($tutores = $resultadoTutores->fetch_assoc()){ ?>
                                    <option value="<?php echo $tutores['id']; ?>" <?php echo ($tutores['id'] == $idTutor) ? 'selected' : ''; ?>><?php echo $tutores['nome']; ?></option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Veterinário *</label>
                        <select name="veterinario" class="form-select" required>
                            <?php while($veterinarios = $resultadoVeterinarios->fetch_assoc()){ ?>
                                <option value="<?php echo $veterinarios['id']; ?>" <?php echo ($veterinarios['id'] == $idVeterinario) ? 'selected' : ''; ?>><?php echo $veterinarios['nome']; ?></option>
                            <?php } ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Serviço *</label>
                        <select name="servico" class="form-select" required>
                            <?php foreach($servicos as $s){ ?>
                                <option value="<?php echo $s; ?>" <?php echo ($s == $servico) ? 'selected' : ''; ?>><?php echo $s; ?></option>
                            <?php } ?>
                        </select>
                    </div>

                    <div class="row">
                        <div class="col-md-7 mb-3">
                            <label class="form-label">Data e Hora de Início *</label>
                            <input type="datetime-local" name="data_hora" value="<?php echo $dataHora; ?>" class="form-control" required>
                        </div>
                        <div class="col-md-5 mb-3">
                            <label class="form-label">Duração (minutos)</label>
                            <select name="duracao" class="form-select">
                                <?php foreach($duracoes as $valor => $texto){ ?>
                                    <option value="<?php echo $valor; ?>" <?php echo ($valor == $duracao) ? 'selected' : ''; ?>><?php echo $texto; ?></option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Observações</label>
                        <textarea name="observacoes" class="form-control" rows="2"><?php echo $obs; ?></textarea>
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
