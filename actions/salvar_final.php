<?php

// Desativa a exibição de erros e avisos para não "sujar" a resposta
error_reporting(0);
ini_set('display_errors', 0);

// Inicia o buffer de saída para garantir que nada vazou antes do tempo
ob_start();

require_once '../config/conexao.php';
require_once '../src/Domain/Entities/Membro.php';
require_once '../src/Domain/Repositories/TokenRepositoryInterface.php';
require_once '../src/Domain/Repositories/MembroRepositoryInterface.php';
require_once '../src/Infrastructure/Persistence/PDOTokenRepository.php';
require_once '../src/Infrastructure/Persistence/PDOMembroRepository.php';
require_once '../src/Application/UseCases/AtualizarMembroComToken.php';

// Limpa qualquer aviso que possa ter surgido durante os "includes"
ob_clean();

$dados = $_POST;
$token_velho = $dados['token_utilizado'] ?? '';

if (!$token_velho) {
    echo '1';
    exit;
}

try {
    $membroRepo = new PDOMembroRepository($pdo);
    $tokenRepo = new PDOTokenRepository($pdo);
    $casoDeUso = new AtualizarMembroComToken($membroRepo, $tokenRepo);

    $resultado = $casoDeUso->executar($token_velho, $dados);

    // Limpa novamente antes de entregar o resultado final
    // Caso o método executar tenha gerado Warnings internos
    ob_clean();

    echo $resultado ? '3' : '2';
} catch (Exception $e) {
    ob_clean();
    echo '4';
}

// Fecha o buffer e envia apenas o que restou (o número)
ob_end_flush();

/*
// Salvando e "Queimando" o Token (salvar_final.php)
// Este arquivo executa o UPDATE e invalida o token para que não possa ser reusado.

require_once '../config/conexao.php';

// Importando as classes da nossa Arquitetura Limpa
require_once '../src/Domain/Entities/Membro.php';
require_once '../src/Domain/Repositories/TokenRepositoryInterface.php';
require_once '../src/Domain/Repositories/MembroRepositoryInterface.php';
require_once '../src/Infrastructure/Persistence/PDOTokenRepository.php';
require_once '../src/Infrastructure/Persistence/PDOMembroRepository.php';
require_once '../src/Application/UseCases/AtualizarMembroComToken.php';

header('Content-Type: application/json');

// --- DADOS RECEBIDOS ---
// Sanitização simples para exemplo (no real use filter_input ou similar)
$dados = $_POST;
$token_velho = $dados['token_utilizado'] ?? '';

if (!$token_velho) {
    echo json_encode('2'); // Erro: token ausente
    exit;
}

// --- ORQUESTRAÇÃO ---
$membroRepo = new PDOMembroRepository($pdo);
$tokenRepo = new PDOTokenRepository($pdo);
$casoDeUso = new AtualizarMembroComToken($membroRepo, $tokenRepo);

// Executa a atualização e invalidação
$resultado = $casoDeUso->executar($token_velho, $dados);

if ($resultado) {
    echo json_encode('3'); // Sucesso
} else {
    echo json_encode('2'); // Erro
}
*/
