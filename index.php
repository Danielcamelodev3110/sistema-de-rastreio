<?php
// index.php
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Sistema de Rastreamento de Produtos</title>
<style>
  body {
    font-family: Arial, sans-serif;
    max-width: 500px;
    margin: 80px auto;
    padding: 0 20px;
    text-align: center;
  }
  h1 { color: #222; font-size: 1.5em; margin-bottom: 10px; }
  p { color: #666; margin-bottom: 30px; }
  .menu {
    display: flex;
    flex-direction: column;
    gap: 12px;
  }
  .menu a {
    display: block;
    padding: 14px;
    background: #2ecc71;
    color: #fff;
    text-decoration: none;
    border-radius: 6px;
    font-weight: bold;
    transition: background 0.2s;
  }
  .menu a:hover { background: #27ae60; }
  .menu a.secundario {
    background: #34495e;
  }
  .menu a.secundario:hover { background: #2c3e50; }
</style>
</head>
<body>

<h1>Sistema de Rastreamento de Produtos</h1>
<p>Selecione uma opção abaixo</p>

<div class="menu">
  <a href="cadastrar.html">Cadastrar Produto</a>
  <a href="painel.php">Painel de Produtos</a>
  <a href="teste.php">Testar Conexão com Banco</a>
</div>

</body>
</html>