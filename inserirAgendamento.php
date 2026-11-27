<?php
include("valida.php");
include("conexão.php");

$cpf = $_POST["cpf"];


if ($cpf == '') {
    die('digite um cpf');
}


$sql = "delete from usuarios where cpf = ?";

$stmt = $conn->prepare($sql);
if ($stmt) {
    $stmt->bind_param("s", $cpf);
    if ($stmt->execute()) {
        header("Location: cadastrousuario.php");
    }
    else {  
        echo "Erro ao atualizar a data de Agendamento.";
    }
} else {
    echo "Erro na  consulta.";
}
?>