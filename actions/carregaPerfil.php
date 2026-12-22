<?php
require_once __DIR__ . '/../config/auth.php';

header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, PUT, POST, DELETE');
header('Access-Control-Allow-Headers: Content-Type');
header('Content-Type: application/json; charset=utf-8');

// Operador não cria nem edita logins
exigeGerenciar();

include_once __DIR__ . '/../config/conexao.php';

// Master vê todos os cargos. Pleno só pode escolher Operador.
if (ehMaster()) {
    $sql = "SELECT * FROM perfil ORDER BY perfil_nome ASC";
} else {
    $sql = "SELECT * FROM perfil WHERE id = " . PERFIL_OPERADOR . " ORDER BY perfil_nome ASC";
}

$stmt = $pdo->prepare($sql);
$stmt->execute();

$result = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (count($result) > 0) {
    echo json_encode($result, JSON_UNESCAPED_UNICODE);
} else {
    echo json_encode(['erro']);
}