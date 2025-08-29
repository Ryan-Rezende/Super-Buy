<?php
require 'config.php';

function testarCompra($id_produto, $total) {
    global $pdo;
    
    $sql = "INSERT INTO compras (id_produto, total) VALUES (:id_produto, :total)";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':id_produto', $id_produto);
    $stmt->bindParam(':total', $total);

    if ($stmt->execute()) {
        return true;
    } else {
        return false;
    }
}
?>
