<?php

header('Content-Type: application/json; charset=utf-8');

// Conexão com o banco
include_once '../config/conexao.php';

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
    FROM convertidos AS m
    INNER JOIN celula AS c
        ON m.celula = c.id
";

    $stmt = $pdo->prepare($sql);
    $stmt->execute();

    $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (count($result) > 0) {

        echo json_encode(
            $result,
            JSON_UNESCAPED_UNICODE
        );

    } else {

        echo json_encode([]);

    }

} catch (PDOException $e) {

    echo json_encode([
        'status' => 'error',
        'message' => $e->getMessage()
    ]);

}

?>
