<?php
// cadastrar.php (modo debug)
ini_set('display_errors', 1);
error_reporting(E_ALL);

header('Content-Type: application/json; charset=utf-8');
header("Access-Control-Allow-Origin: *");
require 'conexao.php';

$data = json_decode(file_get_contents("php://input"), true);

$tag_id = $conn->real_escape_string($data['tag_id'] ?? '');
$nome   = $conn->real_escape_string($data['nome_produto'] ?? '');
$lote   = $conn->real_escape_string($data['lote'] ?? '');

if (empty($tag_id) || empty($nome)) {
    http_response_code(400);
    echo json_encode(["erro" => "Preencha tag_id e nome_produto"]);
    exit;
}

$stmt = $conn->prepare("INSERT INTO produtos (tag_id, nome_produto, lote) VALUES (?, ?, ?)");

if (!$stmt) {
    http_response_code(500);
    echo json_encode(["erro" => "Erro no prepare: " . $conn->error]);
    exit;
}

$stmt->bind_param("sss", $tag_id, $nome, $lote);

if ($stmt->execute()) {
    echo json_encode(["sucesso" => true, "id" => $stmt->insert_id]);
} else {
    http_response_code(500);
    echo json_encode(["erro" => "Erro no execute: " . $stmt->error]);
}

$conn->close();
?>