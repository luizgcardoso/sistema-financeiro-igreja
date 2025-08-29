<?php
include '../conexao.php';

// Inserção segura
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $descricao = $_POST['descricao'];
  $valor = $_POST['valor'];
  $data = $_POST['data'];

  $stmt = $conn->prepare("INSERT INTO entradas (descricao, valor, data) VALUES (?, ?, ?)");
  $stmt->bind_param("sds", $descricao, $valor, $data);
  if ($stmt->execute()) {
    echo "<script>alert('Entrada registrada com sucesso!'); window.location='entradas.php';</script>";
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
  <title>Entradas de Caixa</title>
  <link rel="stylesheet" href="../css/style.css">
</head>

<body>
  <h2>Entradas de Caixa</h2>
  <form method="POST" action="">
    <input type="text" name="descricao" placeholder="Descrição" required>
    <input type="number" step="0.01" name="valor" placeholder="Valor" required>
    <input type="date" name="data" required>
    <button type="submit">Adicionar</button>
  </form>
  <h2>Lista de Entradas</h2>
  <table border="1">
    <tr>
      <th>ID</th>
      <th>Descrição</th>
      <th>Valor</th>
      <th>Data</th>
      <th>Ações</th>
    </tr>
    <?php
    $sql = "SELECT * FROM entradas ORDER BY data DESC";
    $res = $conn->query($sql);
    if ($res && $res->num_rows > 0) {
      while ($row = $res->fetch_assoc()) {
        echo "<tr>
                <td>" . htmlspecialchars($row['id']) . "</td>
                <td>" . htmlspecialchars($row['descricao']) . "</td>
                <td>R$ " . number_format($row['valor'], 2, ',', '.') . "</td>
                <td>" . htmlspecialchars($row['data']) . "</td>
                <td>
                    <a href='../actions/editar.php?id=" . $row['id'] . "&type=entrada'>Editar</a> |
                    <a href='../actions/deletar.php?id=" . $row['id'] . "&type=entrada' onclick=\"return confirm('Tem certeza que deseja excluir?');\">Excluir</a>
                </td>
            </tr>";
      }
    } else {
      echo "<tr><td colspan='5'>Nenhuma entrada registrada.</td></tr>";
    }
    ?>
  </table>
  <p><a href="../index.php">Voltar ao início</a></p>
</body>

</html>