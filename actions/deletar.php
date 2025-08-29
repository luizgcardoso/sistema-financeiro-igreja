<?php
include '../conexao.php';

$id = $_GET['id'] ?? null;
$type = $_GET['type'] ?? null;

if (!$id || !in_array($type, ['entrada', 'saida'])) {
    echo "Parâmetros inválidos.";
    exit;
}

$tabela = $type === 'entrada' ? 'entradas' : 'saidas';

$stmt = $conn->prepare("DELETE FROM $tabela WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->close();

$redirect = $type === 'entrada' ? '../pages/entradas.php' : '../pages/saidas.php';
header("Location: $redirect");
exit;
?>