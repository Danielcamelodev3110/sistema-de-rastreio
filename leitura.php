<?php
// leitura.php
header('Content-Type: application/json; charset=utf-8');
header("Access-Control-Allow-Origin: *");
require 'conexao.php';

$data = json_decode(file_get_contents("php://input"), true);

$tag_id     = $conn->real_escape_string($data['tag_id'] ?? '');
$estacao_id = $conn->real_escape_string($data['estacao_id'] ?? '');
$etapa_id   = (int)($data['etapa_id'] ?? 0);

if (empty($tag_id) || $etapa_id === 0) {
    http_response_code(400);
    echo json_encode(["erro" => "Dados incompletos"]);
    exit;
}

$res = $conn->query("SELECT id FROM produtos WHERE tag_id = '$tag_id'");

if ($res->num_rows === 0) {
    http_response_code(404);
    echo json_encode(["erro" => "Produto não cadastrado"]);
    exit;
}

$produto = $res->fetch_assoc();
$produto_id = $produto['id'];

$stmt = $conn->prepare("INSERT INTO historico_produto (produto_id, etapa_id, leitor_id) VALUES (?, ?, ?)");
$stmt->bind_param("iis", $produto_id, $etapa_id, $estacao_id);
$stmt->execute();

$etapaRes = $conn->query("SELECT nome_etapa FROM etapas_producao WHERE id = $etapa_id");
$etapaNome = $etapaRes->fetch_assoc()['nome_etapa'] ?? 'desconhecido';

$conn->query("UPDATE produtos SET status_atual = '$etapaNome' WHERE id = $produto_id");

echo json_encode(["sucesso" => true, "status" => $etapaNome]);

$conn->close();
?>