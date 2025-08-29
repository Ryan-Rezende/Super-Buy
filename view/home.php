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
    <script>
        function confirmarCompra(url) {
            if (confirm("Você realmente deseja comprar este produto?")) {
                window.location.href = url;
            }
        }
    </script>
</head>

<body>
    <?php include 'nav_bar.php' ?>
    <div class="mt-3"></div>
    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-3">
        <?php
        $sql = "SELECT * FROM produtos";
        $sql = $pdo->query($sql);

        if ($sql->rowCount() > 0) {
            foreach ($sql->fetchAll() as $produto) {
                ?>
                <div class="col mb-3">
                    <div class="card" style="height: 400px;"> 
                        <img class="card-img-top mx-auto" src="<?php echo $produto['figura']; ?>" alt="Imagem do Produto"
                            style="max-width: 50%; height: 200px;"> 
                        <div class="card-body">
                            <h4 class="card-title"><?php echo $produto['nome']; ?></h4>
                            <p class="card-text"><?php echo "R$ " . $produto['preco']; ?></p>
                            <div class="row">
                                <a href="javascript:void(0);" onclick="confirmarCompra('../controller/compra.php?id_produto=<?php echo $produto['id']; ?>&preco=<?php echo $produto['preco']; ?>')" class="btn btn-primary">Comprar</a>
                            </div>

                        </div>
                    </div>
                </div>
                <?php
            }
        }
        ?>
    </div>

    </div>
</body>
</html>
