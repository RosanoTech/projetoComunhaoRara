<?
header('Access-Control-Allow-Origin: *');
header("Access-Control-Allow-Methods: GET,PUT,POST,DELETE");
header('Content-Type: application/json; charset=utf-8');


include_once 'conexao.php';


$login = $_POST("login") ?? null;
$senha_atual = $_POST("senha_atual") ?? null;
$senha_nova = $_POST ("senha_nova") ?? null;
$confirmar_senha = $_POST("confirmar_senha") ?? null;


if (empty($login) || empty($senha_atual) || ($senha_nova) || ($confirmar_senha)){
    
    echo json_encode('1'); // campos obrigatórios faltando
    exit;
}
$sql = "SELECT * FROM login WHERE username = '$login'";

$searchLogin = $pdo->prepare($sql);
$searchLogin->execute();
$rowCount = $searchLogin->rowCount();

if ($rowCount > 0){
    //Verificar a senha atual
    $row_login = $searchLogin->fetch(PDO::FETCH_ASSOC);
            $senhaBanco = $row_login['password'];   
                           
        if(password_verify($senha_atual, $senhaBanco)){
            // Senha verdadeira, vou poder atualizar.
            //UPDATE login SET password = '$2y$10$4ucc51IhDzutieHuZju7Uux3rI1pUxbNuA8OsYV0LjmP28kcU68mC' WHERE username = 'Alicia';
            $hash = password_hash( $senha_nova, PASSWORD_DEFAULT);
            $sql2 = "UPDATE login SET password=? WHERE  username=?";

             $updatePassword = $pdo->prepare($sql2);
            // Os nomes tem que ser igual ao que eu declarei no php
            $updatePassword->execute([
            $hash
            ]);

            if ($updatePassword->rowCount() > 0) {
                echo json_encode('3'); // sucesso
            } else {
                echo json_encode('2'); // erro ou sem alteração
            }
        }else{
            echo "5";
        }
}else{
    echo "4";
}


//if($senha_nova !== $confirmar_senha){
    //echo json_encode('2'); // senha nova n é igual a senha confirmada.
    //exit;

//}

//Colocar a verificação no JS pq?   para poupar o banco de dados, para n sobrecarrega-lo


echo json_encode('ok');

?>