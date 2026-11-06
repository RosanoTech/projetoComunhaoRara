<?php
// =========================================================
// HEADERS
// =========================================================
header("Access-Control-Allow-Origin: *"); // Restrinja ao domínio do front em produção
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header('Content-Type: application/json; charset=utf-8');

// Preflight OPTIONS
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

include_once("../config/conexao.php");

// =========================================================
// HELPERS
// =========================================================

function limpar($campo) {
    return trim($_POST[$campo] ?? '');
}

function apenasDigitos($valor) {
    return preg_replace('/\D/', '', $valor);
}

function responder($status, $code, $message = '', $extra = [], $httpCode = 200) {
    http_response_code($httpCode);
    echo json_encode(array_merge([
        'status'  => $status,
        'code'    => $code,
        'message' => $message
    ], $extra), JSON_UNESCAPED_UNICODE);
    exit;
}

// =========================================================
// SÓ ACEITA POST
// =========================================================

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    responder('error', 4, 'Método não permitido', [], 405);
}

// =========================================================
// RECEBE DADOS
// =========================================================

$nome            = limpar('nome');
$numero_telefone = limpar('numero_telefone');
$cep             = limpar('cep');
$rua             = limpar('rua');
$numero          = limpar('numero');
$bairro          = limpar('bairro');
$cidade          = limpar('cidade');
$estado          = limpar('estado');
$complemento     = limpar('complemento');

// Normalizações
$cep             = apenasDigitos($cep);           // só dígitos
$numero_telefone = apenasDigitos($numero_telefone);
$estado          = strtoupper($estado);

// =========================================================
// VALIDAÇÃO DOS OBRIGATÓRIOS
// =========================================================

$faltando = [];

if ($nome === '')            $faltando[] = 'nome';
if ($numero_telefone === '') $faltando[] = 'numero_telefone';
if ($cep === '')             $faltando[] = 'cep';
if ($rua === '')             $faltando[] = 'rua';
if ($numero === '')          $faltando[] = 'numero';
if ($bairro === '')          $faltando[] = 'bairro';
if ($cidade === '')          $faltando[] = 'cidade';
if ($estado === '')          $faltando[] = 'estado';

if (!empty($faltando)) {
    responder('error', 3, 'Campos obrigatórios não preenchidos', [
        'faltando' => $faltando
    ], 400);
}

// =========================================================
// VALIDAÇÃO DE FORMATO
// =========================================================

$erros = [];

if (mb_strlen($nome) < 3) {
    $erros[] = 'nome';
}

if (strlen($numero_telefone) < 10 || strlen($numero_telefone) > 11) {
    $erros[] = 'numero_telefone';
}

if (strlen($cep) !== 8) {
    $erros[] = 'cep';
}

if (strlen($estado) !== 2) {
    $erros[] = 'estado';
}

if (!empty($erros)) {
    responder('error', 5, 'Dados inválidos', [
        'invalidos' => array_values(array_unique($erros))
    ], 400);
}

// =========================================================
// INSERE NO BANCO
// =========================================================

try {
    $sql = "INSERT INTO convertidos (
        nome, numero_telefone, cep, rua, numero, bairro,
        cidade, estado, complemento
    ) VALUES (
        :nome, :numero_telefone, :cep, :rua, :numero, :bairro,
        :cidade, :estado, :complemento
    )";

    $stmt = $pdo->prepare($sql);

    $stmt->bindValue(':nome',            $nome);
    $stmt->bindValue(':numero_telefone', $numero_telefone);
    $stmt->bindValue(':cep',             $cep);
    $stmt->bindValue(':rua',             $rua);
    $stmt->bindValue(':numero',          $numero);
    $stmt->bindValue(':bairro',          $bairro);
    $stmt->bindValue(':cidade',          $cidade);
    $stmt->bindValue(':estado',          $estado);
    // Complemento opcional: grava NULL se vazio
    $stmt->bindValue(':complemento',     $complemento !== '' ? $complemento : null,
                     $complemento !== '' ? PDO::PARAM_STR : PDO::PARAM_NULL);

    if ($stmt->execute()) {
        responder('success', 1, 'Cadastro realizado com sucesso');
    }

    responder('error', 2, 'Erro ao executar cadastro', [], 500);

} catch (PDOException $e) {
    // Loga o erro real, mas não expõe ao cliente
    error_log('[convertidos] ' . $e->getMessage());
    responder('error', 2, 'Erro ao processar cadastro', [], 500);
}