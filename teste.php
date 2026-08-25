<?php
// teste.php
header('Content-Type: application/json; charset=utf-8');
require 'conexao.php';

echo json_encode(["sucesso" => true, "mensagem" => "Conectado ao banco com sucesso!"]);

$conn->close();
?>