<?php


//Isso é só pra testar e procurar erros
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);


header('Access-Control-Allow-Origin: *');
header("Access-Control-Allow-Methods: GET,PUT,POST,DELETE");
header('Content-Type: application/json; charset=utf-8');

ini_set('display_errors', 1);
error_reporting(1);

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

$nome = $_POST["nome"] ?? null;

$cep = $_POST["cep"] ?? null;

$rua = $_POST["rua"] ?? null;

$bairro = $_POST["bairro"] ?? null;

$cidade = $_POST["cidade"] ?? null;

$estado = $_POST["estado"] ?? null;

$numero = $_POST["numero"] ?? null;

$complemento = $_POST["complemento"] ?? null;

$telefone = $_POST["telefone"] ?? null;


$celula = $_POST["celula"] ?? null;


// ==========================================
// VALIDAÇÃO
// ==========================================
if (
    empty($id) ||
    empty($nome)
) {

    echo 1;

    exit;
}

// ==========================================
// UPDATE
// ==========================================
$sql = "UPDATE convertidos SET

    nome=?,
    cep=?,
    rua=?,
    bairro=?,
    cidade=?,
    estado=?,
    numero=?,
    complemento=?,
    numero_telefone=?,
    celula =?

    

WHERE id=?";

$stmt = $pdo->prepare($sql);

$ok = $stmt->execute([

    $nome,
    $cep,
    $rua,
    $bairro,
    $cidade,
    $estado,
    $numero,
    $complemento,
    $telefone,
    $celula,
    $id
]);

if ($ok) {

    echo 3;

} else {

    echo 2;
}
?>