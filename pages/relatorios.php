<?php
include '../conexao.php';

// Totais
$totais = [
  'entradas' => 0,
  'saidas' => 0
];

// Entradas
$entradas = [];
$res = $conn->query("SELECT * FROM entradas ORDER BY data DESC");
if ($res && $res->num_rows > 0) {
  while ($row = $res->fetch_assoc()) {
    $entradas[] = $row;
    $totais['entradas'] += $row['valor'];
  }
}

// Saídas
$saidas = [];
$res = $conn->query("SELECT * FROM saidas ORDER BY data DESC");
if ($res && $res->num_rows > 0) {
  while ($row = $res->fetch_assoc()) {
    $saidas[] = $row;
    $totais['saidas'] += $row['valor'];
  }
}

$saldo = $totais['entradas'] - $totais['saidas'];
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
  <meta charset="UTF-8">
  <title>Relatório de Entradas e Saídas</title>
  <link rel="stylesheet" href="../css/style.css">
  <style>
  table {
    margin-bottom: 30px;
  }

  .saldo {
    font-weight: bold;
    font-size: 1.2em;
  }
  </style>
</head>

<body>
  <h2>Relatório de Entradas</h2>
  <table border="1">
    <tr>
      <th>ID</th>
      <th>Descrição</th>
      <th>Valor (R$)</th>
      <th>Data</th>
    </tr>
    <?php if (count($entradas) > 0): ?>
    <?php foreach ($entradas as $row): ?>
    <tr>
      <td><?= htmlspecialchars($row['id']) ?></td>
      <td><?= htmlspecialchars($row['descricao']) ?></td>
      <td>R$ <?= number_format($row['valor'], 2, ',', '.') ?></td>
      <td><?= htmlspecialchars($row['data']) ?></td>
    </tr>
    <?php endforeach; ?>
    <tr>
      <td colspan="2"><strong>Total de Entradas</strong></td>
      <td colspan="2"><strong>R$ <?= number_format($totais['entradas'], 2, ',', '.') ?></strong></td>
    </tr>
    <?php else: ?>
    <tr>
      <td colspan="4">Nenhuma entrada registrada.</td>
    </tr>
    <?php endif; ?>
  </table>

  <h2>Relatório de Saídas</h2>
  <table border="1">
    <tr>
      <th>ID</th>
      <th>Descrição</th>
      <th>Valor (R$)</th>
      <th>Data</th>
    </tr>
    <?php if (count($saidas) > 0): ?>
    <?php foreach ($saidas as $row): ?>
    <tr>
      <td><?= htmlspecialchars($row['id']) ?></td>
      <td><?= htmlspecialchars($row['descricao']) ?></td>
      <td>R$ <?= number_format($row['valor'], 2, ',', '.') ?></td>
      <td><?= htmlspecialchars($row['data']) ?></td>
    </tr>
    <?php endforeach; ?>
    <tr>
      <td colspan="2"><strong>Total de Saídas</strong></td>
      <td colspan="2"><strong>R$ <?= number_format($totais['saidas'], 2, ',', '.') ?></strong></td>
    </tr>
    <?php else: ?>
    <tr>
      <td colspan="4">Nenhuma saída registrada.</td>
    </tr>
    <?php endif; ?>
  </table>

  <p class="saldo">Saldo Atual: <strong>R$ <?= number_format($saldo, 2, ',', '.') ?></strong></p>
  <p><a href="../index.php">Voltar ao início</a></p>
</body>

</html>