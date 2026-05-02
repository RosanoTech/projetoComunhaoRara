<?php
header('Content-Type: application/json');
require_once '../../vendor/autoload.php';
require_once '../../config/conexao.php';
// Importe as classes necessárias aqui...

$token_url = $_GET['token'] ?? '';
$chave_secreta = "SoftwareHouse_Jatai_2026_editar_membros_igreja_rara_comunhao_JWT_Gustavo";

$tokenRepo = new PDOTokenRepository($pdo);
$membroRepo = new PDOMembroRepository($pdo);
$validador = new ValidarTokenAcesso($tokenRepo, $chave_secreta);

$tokenValidado = $validador->executar($token_url);

if (!$tokenValidado) {
    http_response_code(401);
    echo json_encode(['error' => 'Token inválido.']);
    exit;
}

$membro = $membroRepo->findByCpf($tokenValidado->cpf);
$stmt = $pdo->prepare("SELECT * FROM membros WHERE id = ?");
$stmt->execute([$membro->id]);
$dados = $stmt->fetch(PDO::FETCH_ASSOC);

echo json_encode($dados);
