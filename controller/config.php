<?php
//criação da base de dados
//declaração do banco
$dsn = "mysql:dbname=restaurante";
//declaração do user
$dbuser = "root";
//declaração do password
$dbpass = "";


//controlando uma excessão
try{
    // verificandos os parâmetros
    $pdo = new PDO($dsn, $dbuser, $dbpass);

}catch(PDOException $e){
    //mensagem em caso de excessão
    echo "Falha ao conectar ao servidor!";

}

