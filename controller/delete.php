<?php
require_once 'config.php';
require_once '../Dao/delete.dao.php';

class DeleteController {
    private $deleteDao;
    private $id;

    public function __construct($pdo) {
        $this->deleteDao = new DeleteDao($pdo);
    }

    public function setId($id) {
        $this->id = addslashes($id);
    }

    public function deletarProduto() {
        if (!empty($this->id)) {
            $resultado = $this->deleteDao->deleteProduto($this->id);

            if ($resultado) {
                echo "
                    <META HTTP-EQUIV=REFRESH CONTENT='0; URL= ../view/tabela.php'>
                    <script type=\"text/javascript\">
                        alert(\"Exclusão concluída! \");
                    </script>
                ";
            } else {
                echo "
                    <META HTTP-EQUIV=REFRESH CONTENT='0; URL= ../view/tabela.php'>
                    <script type=\"text/javascript\">
                        alert(\"Algo deu errado. \");
                    </script>
                ";
            }
        } else {
            echo "
                <META HTTP-EQUIV=REFRESH CONTENT='0; URL= ../view/tabela.php'>
                <script type=\"text/javascript\">
                    alert(\"ID inválido. \");
                </script>
            ";
        }
    }
}

// Lógica de inicialização do controller
if (isset($_GET['id']) && !empty($_GET['id'])) {
    $id = $_GET['id'];

    $deleteController = new DeleteController($pdo);
    $deleteController->setId($id);
    $deleteController->deletarProduto();
} else {
    echo "
        <META HTTP-EQUIV=REFRESH CONTENT='0; URL= ../view/tabela.php'>
        <script type=\"text/javascript\">
            alert(\"ID não fornecido. \");
        </script>
    ";
}
?>
