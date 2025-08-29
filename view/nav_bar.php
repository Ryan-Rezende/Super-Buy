<?php
require '../controller/config.php';
session_start();

$titulo = "Super Buy";

if(isset($_SESSION['nome'])){
    $nome = $_SESSION['nome'];
}

?>
<nav class="navbar navbar-expand-sm navbar-dark bg-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="home.php" href="javascript:void(0)"><?php echo $nome ?></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mynavbar">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mynavbar">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link" aria-current="page" href="home.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="tabela.php">Meus Produtos</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="dashboard.php">Dashboard</a>
                </li>
            </ul>
            <a href="../controller/logout.php" class="btn btn-primary">Log out</a>
        </div>
    </div>
</nav>