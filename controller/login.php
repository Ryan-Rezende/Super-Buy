<?php 
session_start();

require 'config.php';

if(isset($_POST['email']) && !empty($_POST['email']) && isset($_POST['senha']) && !empty($_POST['senha'])){
    $email = addslashes($_POST['email']);
    $senha = (addslashes($_POST['senha']));

    $sql = $pdo->query("SELECT * FROM user WHERE email = '$email' AND senha = '$senha' ");
        if($sql->rowCount()>0){
            $dado = $sql->fetch();
            $_SESSION['id'] = $dado['id'];
            $_SESSION['nome'] = $dado['nome'];
            $_SESSION['email'] = $dado['email'];
            header("Location: ../view/home.php");
        }
}