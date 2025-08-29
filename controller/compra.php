<?php
require 'config.php';

if (isset($_GET['id_produto']) && isset($_GET['preco'])) {
    $id_produto = $_GET["id_produto"];
    $total = $_GET["preco"];

    require '../model/comprar.model.php';

    $return = testarCompra($id_produto, $total);

    if ($return) {
        echo "
            <META HTTP-EQUIV=REFRESH CONTENT='0; URL= ../view/home.php'>
                <script type=\"text/javascript\">
                    alert(\"Compra realizada com sucesso! \");
                </script>
        ";
    } else {
        echo "
            <META HTTP-EQUIV=REFRESH CONTENT='0; URL= ../view/home.php'>
                <script type=\"text/javascript\">
                    alert(\"Falha ao realizar compra \");
                </script>
        ";
    }
}
?>
