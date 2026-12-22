<?php

header('Access-Control-Allow-Origin: *');
header("Access-Control-Allow-Methods: GET,PUT,POST,DELETE");
header('Content-Type: application/json; charset=utf-8');

ini_set('display_errors', 0);
error_reporting(0);

session_start();
require_once __DIR__ . '/../config/auth.php';

// Só Master e Pleno podem editar/excluir. Operador recebe erro 403.
exigeGerenciar();
ob_start();

include_once '../config/conexao.php';

// ==========================================
// RECEBE DADOS
// ==========================================
$id = $_POST["id"] ?? null;

$cpf = $_POST["cpf"] ?? null;

$nome = $_POST["nome"] ?? null;

$datanascimento = $_POST["data_nascimento"] ?? null;

$genero = $_POST["genero"] ?? null;

$cep = $_POST["cep"] ?? null;

$rua = $_POST["rua"] ?? null;

$bairro = $_POST["bairro"] ?? null;

$cidade = $_POST["cidade"] ?? null;

$estado = $_POST["estado"] ?? null;

$numero = $_POST["numero"] ?? null;

$complemento = $_POST["complemento"] ?? null;

$telefone = $_POST["editTelefone"] ?? null;

$estado_civil = $_POST["estado_civil"] ?? null;

$celula = $_POST["celula"] ?? null;

$filhos = $_POST["tem_filhos"] ?? null;

$quantos = $_POST["quantos"] ?? null;

$avancai = $_POST["avancai"] ?? null;

$gabinete = $_POST["gabinete"] ?? null;

$email = $_POST["email"] ?? null;

// ==========================================
// CPF: quem não pode ver o CPF não pode trocá-lo (mantém o do banco)
// ==========================================
if (!empty($id)) {
    $stCpf = $pdo->prepare("SELECT cpf FROM membros WHERE id = ?");
    $stCpf->execute([(int) $id]);
    $cpfAtual = $stCpf->fetchColumn();

    if ($cpfAtual !== false && !podeVerCpf($cpfAtual)) {
        $cpf = $cpfAtual;
    }
}

// ==========================================
// VALIDAÇÃO
// ==========================================
if (
    empty($id) ||
    empty($cpf) ||
    empty($nome) ||
    empty($email)
) {

    echo 1;

    exit;
}

// ==========================================
// UPDATE
// ==========================================
$sql = "UPDATE membros SET

    cpf=?,
    nome=?,
    data_nascimento=?,
    genero=?,
    cep=?,
    rua=?,
    bairro=?,
    cidade=?,
    estado=?,
    numero=?,
    complemento=?,
    numero_telefone=?,
    estado_civil=?,
    celula =?,
    tem_filhos=?,
    quantos=?,
    avancai=?,
    gabinete=?,

    email=?

WHERE id=?";

$stmt = $pdo->prepare($sql);

$ok = $stmt->execute([

    $cpf,
    $nome,
    $datanascimento,
    $genero,
    $cep,
    $rua,
    $bairro,
    $cidade,
    $estado,
    $numero,
    $complemento,
    $telefone,
    $estado_civil,
    $celula,
    $filhos,
    $quantos,
    $avancai,
    $gabinete,
    $email,
    $id
]);

if ($ok) {

    echo 3;

} else {

    echo 2;
}
?>