<?php
// Gerador de Token e Envio (gerar_acesso.php)
// Este arquivo recebe o CPF via AJAX, gera o token JWT e envia por e-mail.

// --- CONFIGURAÇÕES E DEPENDÊNCIAS ---
// Ajuste o caminho se o vendor estiver na raiz: require_once '../vendor/autoload.php';
require_once '../vendor/autoload.php';
require_once '../config/conexao.php';

// Importando as classes da nossa Arquitetura Limpa
require_once '../src/Domain/Entities/Membro.php';
require_once '../src/Domain/Entities/AcessoToken.php';
require_once '../src/Domain/Repositories/MembroRepositoryInterface.php';
require_once '../src/Domain/Repositories/TokenRepositoryInterface.php';
require_once '../src/Infrastructure/Persistence/PDOMembroRepository.php';
require_once '../src/Infrastructure/Persistence/PDOTokenRepository.php';
require_once '../src/Application/UseCases/SolicitarEdicaoMembro.php';

use Firebase\JWT\JWT;
use PHPMailer\PHPMailer\PHPMailer;

header('Content-Type: application/json');

// --- DADOS RECEBIDOS ---
//$cpf = $_POST['cpf'] ?? null;
$cpf = 37072303847;
if (!$cpf) {
    echo json_encode(['status' => 'error', 'message' => 'CPF é obrigatório.']);
    exit;
}

// --- ORQUESTRAÇÃO (DEPENDENCY INJECTION MANUAL) ---
$chave_secreta = "SoftwareHouse_Jatai_2026_editar_membros_igreja_rara_comunhao_JWT_Gustavo";
$membroRepo = new PDOMembroRepository($pdo);
$tokenRepo = new PDOTokenRepository($pdo);

// Instancia o Caso de Uso
$casoDeUso = new SolicitarEdicaoMembro($membroRepo, $tokenRepo, $chave_secreta);

// Executa o processo
$resultado = $casoDeUso->executar($cpf);

// Retorna o resultado para o frontend (jQuery AJAX)
echo json_encode($resultado);
?>
