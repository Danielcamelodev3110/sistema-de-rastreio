<?php
// historico.php
header('Content-Type: application/json; charset=utf-8');
header("Access-Control-Allow-Origin: *");
require 'conexao.php';

$tag_id = $conn->real_escape_string($_GET['tag_id'] ?? '');

if (empty($tag_id)) {
    http_response_code(400);
    echo json_encode(["erro" => "tag_id não informado"]);
    exit;
}

$res = $conn->query("SELECT * FROM produtos WHERE tag_id = '$tag_id'");

if ($res->num_rows === 0) {
    http_response_code(404);
    echo json_encode(["erro" => "Produto não encontrado"]);
    exit;
}

$produto = $res->fetch_assoc();
$produto_id = $produto['id'];

$historicoRes = $conn->query("
    SELECT ep.nome_etapa, h.timestamp, h.observacao
    FROM historico_produto h
    JOIN etapas_producao ep ON ep.id = h.etapa_id
    WHERE h.produto_id = $produto_id
    ORDER BY h.timestamp ASC
");

$historico = [];
while ($row = $historicoRes->fetch_assoc()) {
    $historico[] = $row;
}

echo json_encode([
    "produto" => $produto,
    "linha_do_tempo" => $historico
]);

$conn->close();
?>