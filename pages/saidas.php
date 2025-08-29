<?php
include '../conexao.php';

// Inserção segura
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $descricao = $_POST['descricao'];
  $valor = $_POST['valor'];
  $data = $_POST['data'];

  $stmt = $conn->prepare("INSERT INTO saidas (descricao, valor, data) VALUES (?, ?, ?)");
  $stmt->bind_param("sds", $descricao, $valor, $data);
  if ($stmt->execute()) {
    echo "<script>alert('Saída registrada com sucesso!'); window.location='saidas.php';</script>";
  } else {
    echo "Erro: " . $stmt->error;
  }
  $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
  <meta charset="UTF-8">
  <title>Saídas</title>
  <link rel="stylesheet" href="../css/style.css">
</head>

<body>
  <h2>Registrar Saída</h2>
  <form method="POST" action="">
    <input type="text" name="descricao" placeholder="Descrição" required>
    <input type="number" step="0.01" name="valor" placeholder="Valor (R$)" required>
    <input type="date" name="data" required>
    <button type="submit">Adicionar</button>
  </form>
  <h2>Lista de Saídas</h2>
  <table border="1">
    <tr>
      <th>ID</th>
      <th>Descrição</th>
      <th>Valor (R$)</th>
      <th>Data</th>
      <th>Ações</th>
    </tr>
    <?php
    $result = $conn->query("SELECT * FROM saidas ORDER BY data DESC");
    if ($result && $result->num_rows > 0) {
      while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>" . htmlspecialchars($row['id']) . "</td>
                <td>" . htmlspecialchars($row['descricao']) . "</td>
                <td>R$ " . number_format($row['valor'], 2, ',', '.') . "</td>
                <td>" . htmlspecialchars($row['data']) . "</td>
                <td>
                    <a href='../actions/editar.php?id=" . $row['id'] . "&type=saida'>Editar</a> |
                    <a href='../actions/deletar.php?id=" . $row['id'] . "&type=saida' onclick=\"return confirm('Tem certeza que deseja excluir?');\">Excluir</a>
                </td>
            </tr>";
      }
    } else {
      echo "<tr><td colspan='5'>Nenhuma saída registrada.</td></tr>";
    }
    ?>
  </table>
  <p><a href="../index.php">Voltar ao início</a></p>
</body>

</html>