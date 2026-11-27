<?php

$servidor = "localhost";
$usuario = "root";
$senha = "1234";
$dbname = "sistemas";

$conn = new mysqli($servidor, $usuario, $senha, $dbname);
if ($conn->connect_error) {
    die("Conexão falhou: " . $conn->connect_error);
}
?>
