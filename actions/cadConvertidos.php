<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, PUT, POST, DELETE");
header('Content-Type: application/json; charset=utf-8');

include_once("../config/conexao.php");

// =========================================================
// HELPERS
// =========================================================

function limpar($campo) {
    return trim($_POST[$campo] ?? '');
}

function responder($status, $code, $message = '', $extra = []) {
    echo json_encode(array_merge([
        'status'  => $status,
        'code'    => $code,
        'message' => $message
    ], $extra));
    exit;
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

// =========================================================
// VALIDAÇÃO DOS OBRIGATÓRIOS
// (bate com o texto da modal: Nome, Telefone e CEP)
// =========================================================

$faltando = [];

if ($nome === '')            $faltando[] = 'nome';
if ($numero_telefone === '') $faltando[] = 'numero_telefone';
if ($cep === '')             $faltando[] = 'cep';

// Se o CEP foi informado, os dados de endereço também são obrigatórios
if ($cep !== '') {
    if ($rua === '')    $faltando[] = 'rua';
    if ($bairro === '') $faltando[] = 'bairro';
    if ($cidade === '') $faltando[] = 'cidade';
    if ($estado === '') $faltando[] = 'estado';
}

if (!empty($faltando)) {
    responder('error', 3, 'Campos obrigatórios não preenchidos', [
        'faltando' => $faltando
    ]);
}

// =========================================================
// INSERE NO BANCO — APENAS AS COLUNAS QUE EXISTEM NO FORM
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

    $stmt->bindParam(':nome',            $nome);
    $stmt->bindParam(':numero_telefone', $numero_telefone);
    $stmt->bindParam(':cep',             $cep);
    $stmt->bindParam(':rua',             $rua);
    $stmt->bindParam(':numero',          $numero);
    $stmt->bindParam(':bairro',          $bairro);
    $stmt->bindParam(':cidade',          $cidade);
    $stmt->bindParam(':estado',          $estado);
    $stmt->bindParam(':complemento',     $complemento);

    if ($stmt->execute()) {
        responder('success', 1, 'Cadastro realizado com sucesso');
    } else {
        responder('error', 2, 'Erro ao executar cadastro');
    }

} catch (PDOException $e) {
    responder('error', 2, 'Erro de banco de dados: ' . $e->getMessage());
}