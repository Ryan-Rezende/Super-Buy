<?php
require '../controller/config.php';

if (isset($_GET['id']) && empty($_GET['id']) == false) {
    
    $id = addslashes($_GET['id']);

    $sql = "SELECT * FROM produtos WHERE id = '$id' ";

    $sql = $pdo->query($sql);

    if ($sql->rowCount() > 0) {
        foreach ($sql->fetchAll() as $Produto) {

        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>home</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>

<body>
    <?php include 'nav_bar.php' ?>
    <div class="container align-items-center" style="padding: 100px;">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <h1 class="text-center mb-4">Cadastro de Produtos</h1>
                <form action="../controller/crud.php" method="POST">
                    <input type="hidden" name="acao" value="editar">
                    <input type="hidden" name="id" value="<?php echo $Produto['id']; ?>">
                    <div class="mb-3">
                        <label>Nome</label>
                        <input type="text" name="nome" class="form-control" value=" <?php echo $Produto['nome'] ?>">
                    </div>
                    <div class="mb-3">
                        <label>Preço</label>
                        <input type="text" name="preco" class="form-control" value="<?php echo $Produto['preco'] ?>">
                    </div>
                    <div class="mb-3">
                        <label>Imagem</label>
                        <img src="<?php echo $Produto['figura']; ?>" class="img-thumbnail" style="max-width: 200px;">
                    </div>
                    <div class="mb-3">
                        <div class="row">
                            <button type="submit" class="btn btn-primary">Atualizar</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>