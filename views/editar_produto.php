<?php
    session_start();

    include_once '../config.php';
    include_once '../models/model_produtos.php';
    include_once('header.php');

    $produtos = [];
    if(isset($_GET['id'])){
        $id = $_GET['id'];
        $produtos = Produto::buscarPorId($conn, $id);
    }
    foreach($produtos as $produto){
        $idCategoria = $produto->getIdCategoria();
        $nome = $produto->getNome();
        $descricao = $produto->getDescricao();
        $estoque = $produto->getEstoque();
        $valor = $produto->getValor();
    }

    $resultado = $conn->query("SELECT * FROM categorias_produtos");
?>
    <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 main-content py-4">
        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pb-2 mb-3 border-bottom">
            <h1 class="h2">Editar Produto</h1>
        </div>
        <div class="row">
            <div class="col-2"></div>
            <div class="col-6">
                <form action="../controllers/controller_produtos.php" method="post">
                    <input type="hidden" value="<?php echo $id; ?>" name="id">
                    <div class="mb-3">
                        <label for="formGroupExampleInput" class="form-label">Categoria</label>
                        <select id="inputState" class="form-select" name="categoria">
                        <?php
                            while($categorias = $resultado->fetch_assoc()){
                        ?>
                            <option value="<?php echo $categorias['id']; ?>" <?php echo ($categorias['id'] == $idCategoria) ? 'selected' : ''; ?>><?php echo $categorias['nome']; ?></option>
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
                        <label for="formGroupExampleInput2" class="form-label">Descricao</label>
                        <input type="text" class="form-control" id="formGroupExampleInput2" name="descricao" value="<?php echo $descricao; ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="formGroupExampleInput2" class="form-label">Quantidade</label>
                        <input type="number" step="any" class="form-control" id="formGroupExampleInput2" name="quantidade" value="<?php echo $estoque; ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="formGroupExampleInput2" class="form-label">Valor</label>
                        <input type="number" step="0.01" class="form-control" id="formGroupExampleInput2" name="valor" value="<?php echo $valor; ?>" required>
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
