<?php
header("Access-Control-Allow-Origin: *"); // Restrinja em produção
header("Access-Control-Allow-Methods: GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode([
        'status'  => 'error',
        'message' => 'Método não permitido'
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

include_once '../config/conexao.php';

if (!isset($pdo)) {
    http_response_code(500);
    echo json_encode([
        'status'  => 'error',
        'message' => 'Erro: conexão com o banco de dados não estabelecida.'
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

try {

    // LEFT JOIN garante que convertidos sem célula vinculada apareçam
    // Colunas explícitas evitam colisão de nomes em futuras alterações
    $sql = "
        SELECT
            m.id,
            m.nome,
            m.numero_telefone,
            m.cep,
            m.rua,
            m.numero,
            m.bairro,
            m.cidade,
            m.estado,
            m.complemento,
            m.celula,
            c.nome AS nome_celula
        FROM convertidos AS m
        LEFT JOIN celula AS c
            ON m.celula = c.id
        ORDER BY m.nome ASC
    ";

    $stmt = $pdo->prepare($sql);
    $stmt->execute();

    $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        'status' => 'success',
        'total'  => count($result),
        'data'   => $result
    ], JSON_UNESCAPED_UNICODE);

} catch (PDOException $e) {

    // Loga o erro real, mas não expõe ao cliente
    error_log('[listar-convertidos] ' . $e->getMessage());

    http_response_code(500);
    echo json_encode([
        'status'  => 'error',
        'message' => 'Erro ao listar convertidos'
    ], JSON_UNESCAPED_UNICODE);

}