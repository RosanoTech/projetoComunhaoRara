<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, PUT, POST, DELETE");
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../config/auth.php';
exigeLogin(); // quem não está logado não vê nada

include_once(__DIR__ . "/../config/conexao.php");

try {
    $meuId = (int) $_SESSION['id'];
    $souMaster = (perfilAtual() === PERFIL_MASTER);

    $sql = "SELECT l.id, l.cpf, l.perfil, p.perfil_nome
            FROM login AS l
            INNER JOIN perfil AS p ON p.id = l.perfil";
    $params = [];

    // Pleno e Operador: só o próprio login
    if (!$souMaster) {
        $sql .= " WHERE l.id = :meu_id";
        $params[':meu_id'] = $meuId;
    }

    $sql .= " ORDER BY l.id ASC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);

    $dados = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Quais botões cada linha pode ter (só o Master edita/exclui aqui;
    // ninguém exclui o próprio login)
    foreach ($dados as &$d) {
        $d['pode_editar']  = $souMaster;
        $d['pode_excluir'] = $souMaster && ((int) $d['id'] !== $meuId);
    }
    unset($d);

    echo json_encode([
        'status' => 'success',
        'total'  => count($dados),
        'data'   => $dados
    ]);
} catch (PDOException $e) {
    echo json_encode([
        'status'  => 'error',
        'message' => 'Erro ao listar.',
        'data'    => []
    ]);
}