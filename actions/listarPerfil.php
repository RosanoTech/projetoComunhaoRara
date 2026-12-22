<?php
require_once __DIR__ . '/../config/auth.php';

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, PUT, POST, DELETE");
header('Content-Type: application/json; charset=utf-8');

exigeLogin();

include_once(__DIR__ . "/../config/conexao.php");

try {
    $sql = "SELECT l.id, l.cpf, l.perfil, p.perfil_nome
            FROM login AS l
            INNER JOIN perfil AS p ON p.id = l.perfil";
    $params = [];

    // Pleno e Operador veem só o próprio login. Master vê todos.
    if (!ehMaster()) {
        $sql .= " WHERE l.id = :meu";
        $params[':meu'] = meuId();
    }

    $sql .= " ORDER BY l.id ASC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);

    $dados = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // O servidor já diz o que cada linha permite
    foreach ($dados as &$d) {
        $idLinha = (int) $d['id'];
        $d['pode_editar']       = podeEditarLogin($idLinha);
        $d['pode_excluir']      = podeExcluirLogin($idLinha);
        $d['pode_mudar_perfil'] = podeMudarPerfil($idLinha);

        if (!podeVerCpf($d['cpf'])) {
            $d['cpf'] = null;
        }
    }
    unset($d);

    echo json_encode([
        'status' => 'success',
        'total'  => count($dados),
        'data'   => $dados
    ], JSON_UNESCAPED_UNICODE);

} catch (PDOException $e) {
    error_log('[listarPerfil] ' . $e->getMessage());
    echo json_encode([
        'status'  => 'error',
        'message' => 'Erro ao listar logins',
        'data'    => []
    ]);
}