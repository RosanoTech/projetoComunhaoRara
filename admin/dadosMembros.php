<?php
require_once __DIR__ . '/../config/auth.php';

header('Content-Type: application/json; charset=utf-8');

// Só quem está logado recebe a lista
exigeLogin();

// Conexão com o banco
include_once __DIR__ . '/../config/conexao.php';

// Verifica se a conexão existe
if (!isset($pdo)) {
    die(json_encode([
        'status' => 'error',
        'message' => 'Erro: Conexão com o banco de dados não estabelecida.'
    ]));
}

try {

    $sql = "
    SELECT 
        m.*,
        c.nome AS nome_celula
    FROM membros AS m
    INNER JOIN celula AS c
        ON m.celula = c.id
";

    $stmt = $pdo->prepare($sql);
    $stmt->execute();

    $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // CPF: o servidor remove o que a pessoa não pode ver
    foreach ($result as &$membro) {
        if (!podeVerCpf($membro['cpf'] ?? '')) {
            $membro['cpf'] = null;
        }
    }
    unset($membro);

    echo json_encode($result, JSON_UNESCAPED_UNICODE);

} catch (PDOException $e) {

    error_log('[dadosMembros] ' . $e->getMessage());

    echo json_encode([
        'status' => 'error',
        'message' => 'Erro ao carregar membros'
    ]);

}