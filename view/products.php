<?php
require '../controller/config.php';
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
                <form action="../controller/crud.php" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="acao" value="cadastro">
                    <div class="mb-3">
                        <label>Nome</label>
                        <input type="text" name="nome" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label>Preço</label>
                        <input type="text" name="preco" class="form-control" pattern="\d+(\.\d{2})?$"
                            title="Use o formato numérico com ponto como separador decimal e  duas casas decimais (por exemplo, 10.50)"
                            required>
                    </div>
                    <div class="mb-3">
                        <label>Imagem</label>
                        <input type="file" name="figura" accept="image/*" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <div class="row">
                            <button type="submit" class="btn btn-primary">Enviar</button>
                        </div>


                    </div>
                </form>
            </div>
        </div>
    </div>
</body>