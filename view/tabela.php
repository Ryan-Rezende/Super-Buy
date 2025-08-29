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
    <div class="container mt-3">

        <h2>Listagem de produtos</h2>
        <a href="products.php" class="btn btn-primary">Novo Produto</a>

        <p>Todos os itens cadastrados em sua plataforma:</p>
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Item</th>
                    <th>Preço</th>
                    <th>Imagem</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = "select * from produtos";
                $sql = $pdo->query($sql);

                if ($sql->rowCount() > 0) {
                    foreach ($sql->fetchAll() as $Produto) {
                        echo '<tr>';
                        echo '<td>' . $Produto['nome'] . '</td>';
                        echo '<td>' . "R$ " . $Produto['preco'] . '</td>';
                        echo '<td><img src="' . $Produto['figura'] . '" alt="Imagem da Pizza" style="max-width: 100px; max-height: 100px;"></td>';
                        echo '<td>
                            <a href="editProducts.php?id=' . $Produto['id'] . '" class="btn btn-primary">Editar</a>
                            <a href="../controller/delete.php?id=' . $Produto['id'] . '" class="btn btn-danger">Excluir</a>
                        </td>';
                        echo '</tr>';
                    }
                }
                ?>
            </tbody>
        </table>
    </div>

</body>
</html>
