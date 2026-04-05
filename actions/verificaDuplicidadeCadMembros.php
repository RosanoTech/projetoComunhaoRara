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
$cpf = preg_replace('/\D/', '', $_POST["cpf"] ?? null);
//$cpf= "99746828002";

// Validação de campos obrigatórios
if ( empty($cpf)) {

    echo json_encode('1'); // campos obrigatórios faltando
    exit;
} else {
// aqui os nomes tem que ser igual aos nomes que está na  tabela do banco de dados
    $sql = "SELECT *  FROM membros
           WHERE cpf=?";
    
    $stmt = $pdo->prepare($sql);
    // Os nomes tem que ser igual ao que eu declarei no php
    $stmt->execute([$cpf]);

    if ($stmt->rowCount() > 0) {
        echo json_encode('3'); // sucesso
    } else {
        echo json_encode('2'); // erro ou sem alteração
    }
}
?>
