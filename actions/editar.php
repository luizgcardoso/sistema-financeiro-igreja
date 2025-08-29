<?php
include '../conexao.php';

$id = $_GET['id'] ?? null;
$type = $_GET['type'] ?? null;

if (!$id || !in_array($type, ['entrada', 'saida'])) {
  echo "Parâmetros inválidos.";
  exit;
}

$tabela = $type === 'entrada' ? 'entradas' : 'saidas';

// Busca os dados atuais
$stmt = $conn->prepare("SELECT * FROM $tabela WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result();
$row = $res->fetch_assoc();
$stmt->close();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $descricao = $_POST['descricao'];
  $valor = $_POST['valor'];
  $data = $_POST['data'];
  $stmt = $conn->prepare("UPDATE $tabela SET descricao=?, valor=?, data=? WHERE id=?");
  $stmt->bind_param("sdsi", $descricao, $valor, $data, $id);
  $stmt->execute();
  $stmt->close();
  $redirect = $type === 'entrada' ? '../pages/entradas.php' : '../pages/saidas.php';
  echo "<script>alert('Atualizado com sucesso!');window.location='$redirect';</script>";
  exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
  <meta charset="UTF-8">
  <title>Editar <?php echo $type === 'entrada' ? 'Entrada' : 'Saída'; ?></title>
  <link rel="stylesheet" href="../css/style.css">
</head>

<body>
  <h2>Editar <?php echo $type === 'entrada' ? 'Entrada' : 'Saída'; ?></h2>
  <form method="POST">
    <input type="text" name="descricao" value="<?php echo htmlspecialchars($row['descricao']); ?>" required>
    <input type="number" step="0.01" name="valor" value="<?php echo $row['valor']; ?>" required>
    <input type="date" name="data" value="<?php echo $row['data']; ?>" required>
    <button type="submit">Salvar</button>
  </form>
  <p><a href="<?php echo $type === 'entrada' ? '../pages/entradas.php' : '../pages/saidas.php'; ?>">Voltar</a></p>
</body>

</html>