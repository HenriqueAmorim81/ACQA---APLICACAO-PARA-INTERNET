<?php
include("valida.php");
include("conexão.php");

$cpf = $_POST["cpf"];
$senha = $_POST["senha"];
$nome = $_POST["nome"];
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


$sql = "insert into usuarios (cpf, senha, nome, dataAgendamento) values (?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
if ($stmt) {
    $stmt->bind_param("ssss", $cpf, $senha, $nome, $dataAgendamento);
    if ($stmt->execute()) {
        header("Location: cadastrousuario.php");
    }
    else {
        echo "Erro ao inserir o usuário.";
    }
}else {
    echo "Erro na  consulta.";
}
?>