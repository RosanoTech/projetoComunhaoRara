<?php
//Busca membro por CPF via AJAX e retorna JSON.

header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, PUT, POST, DELETE');
header('Access-Control-Allow-Headers: Content-Type');
header('Content-Type: application/json; charset=utf-8');

ini_set('display_errors', 1); // ATIVE para testar
error_reporting(E_ALL);



include_once '../config/conexao.php';

$sql = "SELECT * FROM perfil 
        WHERE id <> 3 
        ORDER BY perfil_nome ASC";
        

$stmt = $pdo->prepare($sql);
$stmt->execute();

$result = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (count($result) > 0) {
    echo json_encode($result, JSON_UNESCAPED_UNICODE);
}elseif(count($result) < 0){
    echo json_encode("Não há nenhum perfil para listar.", JSON_UNESCAPED_UNICODE);
} 
else {
    echo json_encode(['erro']);
}