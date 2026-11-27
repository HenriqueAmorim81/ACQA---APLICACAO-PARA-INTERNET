<?php
include("valida.php");
include("conexão.php");

$cpf = $_POST["cpf"];
$senha = $_POST["senha"];
$nome = $_POST["nome"];
$cpfanterior = $_POST["cpfanterior"];
$dataAgendamento = str_replace("T", " ", $_POST["dataAgendamento"]);


if ($cpf == '') {
    die('digite um cpf');
}
if ($senha == '') {
    die('digite uma senha');
}
if ($nome == '') {
    die('digite um nome');
}

if ($cpfanterior == '') {
    die('digite o cpf anterior');
}

$sql = "update usuarios set cpf = ?, senha = ?, nome = ?, dataAgendamento = ? where cpf = ?";

$stmt = $conn->prepare($sql);
if ($stmt) {
    $stmt->bind_param("sssss", $cpf, $senha, $nome, $dataAgendamento, $cpfanterior);
    if ($stmt->execute()) {
        header("Location: cadastrousuario.php");
    }
    else {  
        echo "Erro ao alterar o usuário.";
    }
} else {
    echo "Erro na  consulta.";
}
?>