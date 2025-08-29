<?php
include '../conexao.php';

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    die("Acesso inválido.");
}

$id = $_POST['id'] ?? null;
$descricao = $_POST['descricao'] ?? null;
$valor = $_POST['valor'] ?? null;
$data = $_POST['data'] ?? null;
$type = $_POST['type'] ?? null;

if (!$id || !$descricao || !$valor || !$data || !$type) {
    die("Dados do formulário incompletos!");
}

if ($type === 'entrada') {
    $sql = "UPDATE entradas SET descricao='$descricao', valor='$valor', data='$data' WHERE id = $id";
    $redirect = "../pages/entradas.php";
} else {
    $sql = "UPDATE saidas SET descricao='$descricao', valor='$valor', data='$data' WHERE id = $id";
    $redirect = "../pages/saidas.php";
}

if ($conn->query($sql) === TRUE) {
    header("Location: $redirect");
} else {
    echo "Erro ao atualizar: " . $conn->error;
}
?>