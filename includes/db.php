<?php
$servername = "localhost"; 
$username = "root";   
$password = "";     
$dbname = "banco_eventos"; 

    $conexao = new mysqli($servername, $username, $password, $dbname);
    if ($conexao->connect_error){//acontecer = true
    die("Conexao falhou" . $conexao->connect_error);//usa o ponto para concatenar textos
    }
?>