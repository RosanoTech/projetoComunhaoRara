<?php
//Atualiza os dados do membro (UPDATE) – versão principal atual.

require_once '../config/conexao.php';

$id = $_POST['id'] ?? null;
$cpf = $_POST['cpf'] ?? null;
$nome = $_POST['nome'] ?? null;
$data = $_POST['data_nascimento'] ?? null;
$telefone = $_POST['numero_telefone'] ?? null;
$email = $_POST['email'] ?? null;

if (!$id || !$cpf || !$nome || !$data || !$telefone || !$email) {
  echo json_encode(['status' => 1]);
  exit;
}

$dataObj = DateTime::createFromFormat('d/m/Y', $data);
$data = $dataObj ? $dataObj->format('Y-m-d') : null;

$sql = "UPDATE membros SET
  cpf=?, nome=?, data_nascimento=?, genero=?,
  cep=?, rua=?, bairro=?, cidade=?, estado=?, numero=?, complemento=?,
  numero_telefone=?, estado_civil=?, tem_filhos=?, quantos=?,
  avancai=?, gabinete=?, email=?
WHERE id=?";

$stmt = $pdo->prepare($sql);
$stmt->execute([
  $cpf, $nome, $data, $_POST['genero'],
  $_POST['cep'], $_POST['rua'], $_POST['bairro'], $_POST['cidade'],
  $_POST['estado'], $_POST['numero'], $_POST['complemento'],
  $telefone, $_POST['estado_civil'], $_POST['tem_filhos'],
  $_POST['quantos'], $_POST['avancai'], $_POST['gabinete'],
  $email, $id
]);

echo json_encode(['status' => 3]);
