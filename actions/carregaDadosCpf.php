<?php
//Carrega dados de um membro pelo CPF.
header('Content-Type: application/json; charset=utf-8');

require_once '../config/conexao.php';

/* =========================
   BUSCA POR CPF
   ========================= */
$cpf = preg_replace('/\D/', '', $_GET['cpf'] ?? '');

if (!$cpf) {
  die("CPF inválido");
}

$stmt = $pdo->prepare("SELECT * FROM membros WHERE cpf = :cpf LIMIT 1");
$stmt->execute([':cpf' => $cpf]);
$membro = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$membro) {
  die("Membro não encontrado");
}

/* =========================
   ATUALIZAÇÃO
   ========================= */

   //Depois do metodo POST, fazer as variaveis php, pq vai vim do JS.
   // Fazer o Ajax, para chegar aqui. e devolver os dados carregados para o JS e carregar eles na tela editarMembro.php

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

  function post($campo) {
    return trim($_POST[$campo] ?? '');
  }

  $sql = "
    UPDATE membros SET
      nome = :nome,
      data_nascimento = :data_nascimento,
      genero = :genero,
      cep = :cep,
      rua = :rua,
      numero = :numero,
      complemento = :complemento,
      bairro = :bairro,
      cidade = :cidade,
      estado = :estado,
      estado_civil = :estado_civil,
      celula= :celula,
      tem_filhos = :tem_filhos,
      quantos = :quantos,
      avancai = :avancai,
      gabinete = :gabinete,
      email = :email,
      numero_telefone = :numero_telefone
    WHERE cpf = :cpf
  ";

  $stmt = $pdo->prepare($sql);
  $stmt->execute([
    ':nome'            => post('nome'),
    ':data_nascimento' => post('data_nascimento'),
    ':genero'          => post('genero'),
    ':cep'             => post('cep'),
    ':rua'             => post('rua'),
    ':numero'          => post('numero'),
    ':complemento'     => post('complemento'),
    ':bairro'          => post('bairro'),
    ':cidade'          => post('cidade'),
    ':estado'          => post('estado'),
    ':estado_civil'    => post('estado_civil'),
    ':celula'    => post('celula'),
    ':tem_filhos'      => post('tem_filhos'),
    ':quantos'         => post('quantos'),
    ':avancai'         => post('avancai'),
    ':gabinete'        => post('gabinete'),
    ':email'           => post('email'),
    ':numero_telefone' => post('numero_telefone'),
    ':cpf'             => $cpf
  ]);

  header("Location: administrativo.php?editado=1");
  exit;
}
?>
