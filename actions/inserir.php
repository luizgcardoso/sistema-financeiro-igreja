<?php
include '../conexao.php';

$descricao = $_POST['descricao'];
$valor = $_POST['valor'];
$data = $_POST['data'];

$sql = "INSERT INTO entradas (descricao, valor, data) VALUES ('$descricao', '$valor', '$data')";

if ($conn->query($sql) === TRUE) {
    header("Location: ../pages/entradas.php");
} else {
    echo "Erro: " . $conn->error;
}
?>
