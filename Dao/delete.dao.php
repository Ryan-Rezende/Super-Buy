<?php
require 'config.php';  
class DeleteDao {
    private $pdo;

    public function __construct($pdo){
        $this->pdo = $pdo;
    }

    public function deleteProduto($id){
        $sql = "DELETE FROM produtos WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }
}
?>
