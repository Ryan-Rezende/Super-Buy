<?php
require 'config.php'; //configuração e informações do banco
switch ($_REQUEST["acao"]) {
    case "cadastro":
        if (isset($_POST['nome']) && !empty($_POST['nome']) && isset($_POST['preco']) && !empty($_POST['preco']) && isset($_FILES['figura'])) {
            $nome = $_POST["nome"];
            $preco = $_POST["preco"];

            $diretorio = '../img/';
            $extensao = strtolower(substr($_FILES['figura']['name'] , -4));
            $novo_nome = md5(time()) . $extensao;

            if (move_uploaded_file($_FILES['figura']['tmp_name'], $diretorio . $novo_nome)) {

                $caminhoImagem = $diretorio . $novo_nome;

                $sql = "INSERT INTO produtos SET nome = '$nome', preco = '$preco', figura = '$caminhoImagem'";


                if ($pdo->query($sql)) {
                    echo "
                        <META HTTP-EQUIV=REFRESH CONTENT='0; URL= ../view/tabela.php'>
                            <script type=\"text/javascript\">
                                alert(\"Adicionado com sucesso! \");
                            </script>
                    ";
                }else{
                    echo "
                        <META HTTP-EQUIV=REFRESH CONTENT='0; URL= ../view/home.php'>
                            <script type=\"text/javascript\">
                                alert(\"Falha ao cadastrar! \");
                            </script>
                    ";
                }
            }



        }

        break;
    case "editar":
        require 'config.php';

        // Verificar se o ID do produto foi enviado
        if (isset($_POST['id'])) {
            // Receber o ID do produto
            $id = $_POST['id'];

            // Restante do código para processar a atualização do produto
            // Aqui você pode usar $id para acessar o ID do produto e realizar a atualização no banco de dados
        } else {
            // Lidar com o caso em que o ID do produto não foi enviado
            echo "ID do produto não foi enviado.";
        }


        if (isset($_POST['nome']) && empty($_POST['nome']) == false) {
            $nome = addslashes($_POST['nome']);
            $preco = addslashes($_POST['preco']);

            $sql = "UPDATE produtos SET nome = '$nome', preco = '$preco' WHERE id = '$id' ";

            $sql = $pdo->exec($sql);
            if ($sql) {
                echo "
                <META HTTP-EQUIV=REFRESH CONTENT='0; URL= ../view/tabela.php'>
                    <script type=\"text/javascript\">
                        alert(\"Atualização concluída! \");
                    </script>
                ";
            }


        }
        break;
    case "excluir":
        //code
        break;
    default:
        break;
}
