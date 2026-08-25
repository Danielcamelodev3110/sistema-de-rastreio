<?php
// conexao.php
$host    = "sql312.infinityfree.com";
$usuario = "if0_42747199";
$senha   = "Isadan0026";
$banco   = "if0_42747199_rastreamento"; // confirme o nome exato no painel InfinityFree

$conn = new mysqli($host, $usuario, $senha, $banco);

if ($conn->connect_error) {
    http_response_code(500);
    die(json_encode(["erro" => "Falha na conexão: " . $conn->connect_error]));
}

$conn->set_charset("utf8mb4");
?>