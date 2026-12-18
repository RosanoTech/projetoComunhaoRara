<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, PUT, POST, DELETE");
header('Content-Type: application/json; charset=utf-8');

include_once("../config/conexao.php");

try {
    $sql = "SELECT l.id, l.cpf, l.perfil, p.perfil_nome 
        FROM login AS l
        INNER JOIN perfil AS p ON p.id = l.perfil
        ORDER BY l.id ASC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute();

    $dados = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        'status' => 'success',
        'total'  => count($dados),
        'data'   => $dados
    ]);
} catch (PDOException $e) {
    echo json_encode([
        'status'  => 'error',
        'message' => 'Erro ao listar: ' . $e->getMessage(),
        'data'    => []
    ]);
}
?>