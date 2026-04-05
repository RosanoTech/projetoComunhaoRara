<?php
header('Access-Control-Allow-Origin: *');
header("Access-Control-Allow-Methods: GET,PUT,POST,DELETE");
header('Content-Type: application/json; charset=utf-8');

ini_set('display_errors', 0);
error_reporting(0);

session_start();
ob_start();

include_once '../config/conexao.php';

/*
id=13&nome=Calebe%20Andr%C3%A9%20Igor%20Castro&data_nascimento=2025-09-15&cpf=499.417.288&genero=masculino&cep=79815-356&rua=Rua%20Gislaine%20Rasselen%20Chaves&numero=65&complemento=Casa&bairro=Jardim%20Syria%20Rasselen&cidade=Dourados&estado=MS&estado_civil=casado&tem_filhos=nao&quantos=5&avancai=sim&gabinete=sim&telefone=(11)%209888444601&email=calebe-castro88%40yogoothies.com.br
*/ 
// Pega os dados enviados pelo formulário
// o SPost vem do front, nomes do html: name, id etc...
$id = $_POST["id"];
$cpf = $_POST["cpf"] ?? null;
$nome = $_POST["nome"] ?? null;
$datanascimento = $_POST["data_nascimento"] ?? null;
$genero = $_POST["genero"];
$cep = $_POST["cep"] ?? null;
$rua = $_POST["rua"] ?? null;
$bairro = $_POST["bairro"] ?? null;
$cidade = $_POST["cidade"] ?? null;
$estado = $_POST["estado"] ?? null;
$numero = $_POST["numero"] ?? null;
$complemento = $_POST["complemento"] ?? null;
$telefone = $_POST["telefone"] ?? null;
$estado_civil = $_POST["estado_civil"];
$filhos = $_POST ["tem_filhos"];
$quantos = $_POST ["quantos"] ?? null;
$avancai = $_POST ["avancai"];
$gabinete= $_POST["gabinete"];
$email = $_POST["email"] ?? null;


// Validação de campos obrigatórios
if ( empty($cpf) || empty($nome) || empty($datanascimento) || empty($email)
    || empty($telefone) || empty($numero) || empty($bairro)
    || empty($cep) || empty($cidade) || empty($estado) || empty($complemento)) {

    echo json_encode('1'); // campos obrigatórios faltando
    exit;
} else {
// aqui os nomes tem que ser igual aos nomes que está na  tabela do banco de dados
    $sql = "UPDATE membros SET
                cpf=?, nome=?, data_nascimento=?, genero=?,
                cep=?,rua=?, bairro=?,cidade=?,estado=?,numero=?, complemento=?, numero_telefone=?,
                estado_civil=?, tem_filhos=?, quantos=?, avancai=?,gabinete=?,email=?
            WHERE id=?";
    
    $stmt = $pdo->prepare($sql);
    // Os nomes tem que ser igual ao que eu declarei no php
    $stmt->execute([
        $cpf, $nome, $datanascimento,
        $genero, $cep, $rua , $bairro, $cidade, $estado, $numero, $complemento, $telefone,
        $estado_civil, $filhos, $quantos, $avancai, $gabinete, $email, $id
    ]);

    if ($stmt->rowCount() > 0) {
        echo json_encode('3'); // sucesso
    } else {
        echo json_encode('2'); // erro ou sem alteração
    }
}
