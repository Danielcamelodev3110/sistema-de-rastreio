<?php
// painel.php
require 'conexao.php';

$res = $conn->query("SELECT * FROM produtos ORDER BY data_criacao DESC");
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Painel de Produtos</title>
<style>
  body { font-family: Arial, sans-serif; max-width: 900px; margin: 40px auto; padding: 0 20px; }
  table { width: 100%; border-collapse: collapse; margin-top: 20px; }
  th, td { border: 1px solid #ddd; padding: 8px 12px; text-align: left; }
  th { background: #2ecc71; color: white; }
  tr:nth-child(even) { background: #f9f9f9; }
  a { color: #2ecc71; text-decoration: none; }
</style>
</head>
<body>

<h1>Painel de Produtos</h1>

<table>
  <tr>
    <th>ID</th>
    <th>Tag</th>
    <th>Produto</th>
    <th>Lote</th>
    <th>Status Atual</th>
    <th>Criado em</th>
    <th>Ver Histórico</th>
  </tr>
  <?php while ($row = $res->fetch_assoc()): ?>
  <tr>
    <td><?= $row['id'] ?></td>
    <td><?= htmlspecialchars($row['tag_id']) ?></td>
    <td><?= htmlspecialchars($row['nome_produto']) ?></td>
    <td><?= htmlspecialchars($row['lote']) ?></td>
    <td><?= htmlspecialchars($row['status_atual']) ?></td>
    <td><?= $row['data_criacao'] ?></td>
    <td><a href="produto.html?tag_id=<?= urlencode($row['tag_id']) ?>" target="_blank">Ver</a></td>
  </tr>
  <?php endwhile; ?>
</table>

</body>
</html>
<?php $conn->close(); ?>