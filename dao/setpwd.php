<?php

header('Access-Control-Allow-Origin: *');
header("Access-Control-Allow-Methods: GET,PUT,POST,DELETE");
header('Content-Type: application/json; charset=utf-8');

include_once 'conexao.php';


$login = $_POST['login'] ?? null;
$senha_atual = $_POST['senha_atual'] ?? null;
$senha_nova = $_POST['senha_nova'] ?? null;
$confirmar_senha = $_POST['confirmar_senha'] ?? null;


if(
    empty($login) ||
    empty($senha_atual) ||
    empty($senha_nova) ||
    empty($confirmar_senha)
){

    echo json_encode('1');
    exit;

}


if($senha_nova !== $confirmar_senha){

    echo json_encode('2');
    exit;

}


$sql = "
SELECT *
FROM login
WHERE username = :login
";


$searchLogin = $pdo->prepare($sql);

$searchLogin->execute([
    ':login'=>$login
]);


$rowCount = $searchLogin->rowCount();


if($rowCount > 0){


    $row_login = $searchLogin->fetch(PDO::FETCH_ASSOC);

    $senhaBanco = $row_login['password'];


    if(password_verify($senha_atual,$senhaBanco)){


        $hash = password_hash(
            $senha_nova,
            PASSWORD_DEFAULT
        );


        $sql2 = "
        UPDATE login 
        SET password = :password
        WHERE username = :username
        ";


        $updatePassword = $pdo->prepare($sql2);


        $updatePassword->execute([
            ':password'=>$hash,
            ':username'=>$login
        ]);


        echo json_encode('3');


    }else{

        echo json_encode('5');

    }


}else{


    echo json_encode('4');

}


?>