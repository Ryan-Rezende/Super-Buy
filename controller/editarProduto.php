<?php
require 'config.php';

$id = addslashes($_GET['id']);

if (isset($_POST['nome']) && empty($_POST['nome']) == false) {
    $nome = addslashes($_POST['nome']);
    $preco = addslashes($_POST['preco']);

    $sql = "UPDATE produto SET nome = '$nome', preco = '$preco' WHERE id = '$id' ";

    $sql = $pdo->query($sql);
    echo "
        <META HTTP-EQUIV=REFRESH CONTENT='0; URL= ../view/products.php'>
            <script type=\"text/javascript\">
                alert(\"Atualização concluída! \");
            </script>
        ";

}