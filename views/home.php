<?php
error_reporting(E_ALL);
ini_set('display_errors', '1');

    session_start();
    include_once 'header.php';
    if(!isset($_SESSION['login'])) {
        header("Location: ../views/login.php");
        exit();
    }
?>
        <div class="col-6">
            <?php
                // Sessão Home
                if(isset($_GET['home'])) {
            ?>
                <img src="../img/home.jpg" style="width: 300px;">
            <?php
                }else if(isset($_GET['pets'])) {
            ?>
            <a href="new_pet.php" class="btn btn-success rounded-pill btn-sm mt-3">Novo</a>
            <div class="row mt-3 text-center">
                <table class="table">
                    <thead>
                        <tr>
                            <th scope="col">First</th>
                            <th scope="col">Last</th>
                            <th scope="col">Handle</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            for($i = 0; $i < 10; $i++) {
                        ?>
                        <tr>
                            <td>Mark</td>
                            <td>Otto</td>
                            <td><a class="btn btn-primary" href="pet.php?id=<?php echo $i+1; ?>">Ver</a></td>
                        </tr>
                        <?php
                            }
                        ?>
                    </tbody>
                </table>
            </div>
            <?php
                }else if(isset($_GET['tutores'])){
            ?>
            <a href="new_tutor.php" class="btn btn-success rounded-pill btn-sm mt-3">Novo</a>
            <div class="row mt-3 text-center">
                <table class="table">
                    <thead>
                        <tr>
                            <th scope="col">First</th>
                            <th scope="col">Last</th>
                            <th scope="col">Handle</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            for($i = 0; $i < 10; $i++) {
                        ?>
                        <tr>
                            <td>Mark</td>
                            <td>Otto</td>
                            <td><a class="btn btn-primary" href="tutor.php?id=<?php echo $i+1; ?>">Ver</a></td>
                        </tr>
                        <?php
                            }
                        ?>
                    </tbody>
                </table>
            </div>
            <?php
                }else if(isset($_GET['produtos'])) {
            ?>
            <a href="new_produto.php" class="btn btn-success rounded-pill btn-sm mt-3">Novo</a>
            <div class="row mt-3 text-center">
                <table class="table">
                    <thead>
                        <tr>
                            <th scope="col">First</th>
                            <th scope="col">Last</th>
                            <th scope="col">Handle</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            for($i = 0; $i < 10; $i++) {
                        ?>
                        <tr>
                            <td>Mark</td>
                            <td>Otto</td>
                            <td><a class="btn btn-primary" href="produto.php?id=<?php echo $i+1; ?>">Ver</a></td>
                        </tr>
                        <?php
                            }
                        ?>
                    </tbody>
                </table>
            </div>
            <?php
                }else if(isset($_GET['veterinario'])) {
            ?>
                <div class="row">
                    <div class="col-4">
                        <div class="card text-center mb-3" style="width: 200px;">
                            <div class="card-body">
                                <h1 class="card-title"><i class="bi bi-calendar-week-fill"></i></h1>
                                <p class="card-text">Agendamentos</p>
                                <a href="?agenda&veterinario" class="btn btn-outline-secondary">Acessar</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="card text-center mb-3" style="width: 200px;">
                            <div class="card-body">
                                <h1 class="card-title"><i class="bi bi-clipboard2-check-fill"></i></h1>
                                <p class="card-text">Consultas</p>
                                <a href="?consulta&veterinario" class="btn btn-outline-secondary">Acessar</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="card text-center mb-3" style="width: 200px;">
                            <div class="card-body">
                                <h1 class="card-title"><i class="bi bi-file-earmark-spreadsheet-fill"></i></h1>
                                <p class="card-text">Receitas</p>
                                <a href="?receita&veterinario" class="btn btn-outline-secondary">Acessar</a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php
                    if(isset($_GET['agenda'])){
                ?>
                <div class="row">
                    <table class="table">
                        <thead>
                            <tr>
                                <th scope="col">Agenda</th>
                                <th scope="col">First</th>
                                <th scope="col">Last</th>
                                <th scope="col">Handle</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <th scope="row">1</th>
                                <td>Mark</td>
                                <td>Otto</td>
                                <td>@mdo</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            <?php
                }else if(isset($_GET['consulta'])){
            ?>
                <div class="row">
                    <table class="table">
                        <thead>
                            <tr>
                                <th scope="col">Consulta</th>
                                <th scope="col">First</th>
                                <th scope="col">Last</th>
                                <th scope="col">Handle</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <th scope="row">1</th>
                                <td>Mark</td>
                                <td>Otto</td>
                                <td>@mdo</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            <?php
                }else if(isset($_GET['receita'])){
            ?>
                <div class="row">
                    <table class="table">
                        <thead>
                            <tr>
                                <th scope="col">Receita</th>
                                <th scope="col">First</th>
                                <th scope="col">Last</th>
                                <th scope="col">Handle</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <th scope="row">1</th>
                                <td>Mark</td>
                                <td>Otto</td>
                                <td>@mdo</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            <?php } ?>
            <?php
                }else if(isset($_GET['dashboard'])) {
            ?>
            <?php
                }
            ?>
        </div>
        
    </div>
<?php
    include_once 'footer.php';
?>


