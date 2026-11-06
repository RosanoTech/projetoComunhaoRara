<?php

session_start();

include_once '../config/conexao.php';


$username = $_POST['username'];
$password = $_POST['password'];


if (empty($username) || empty($password)) {

    echo '3';

} else {

    // Busca usuário pelo username
    $query_usuario = "
        SELECT id, cpf, username, password 
        FROM login 
        WHERE username = :username 
        LIMIT 1
    ";


    $stmt = $pdo->prepare($query_usuario);

    $stmt->execute([
        ':username' => $username
    ]);


    $rowCount = $stmt->rowCount();


    if ($rowCount != 0) {

        $row_usuario = $stmt->fetch(PDO::FETCH_ASSOC);

        $senhaBanco = $row_usuario['password'];


        // Validação da senha criptografada
        if (password_verify($password, $senhaBanco)) {


            $cpf = $row_usuario['cpf'];


            // Busca nome do membro pelo CPF
            $sql = "
                SELECT nome 
                FROM membros 
                WHERE cpf = :cpf
            ";


            $getNome = $pdo->prepare($sql);

            $getNome->execute([
                ':cpf' => $cpf
            ]);


            $rowCount2 = $getNome->rowCount();


            if ($rowCount2 > 0) {

                $row_usuario2 = $getNome->fetch(PDO::FETCH_ASSOC);

                $nome = $row_usuario2['nome'];

            } else {

                $nome = null;

            }


            // Criação da sessão do usuário
            $_SESSION['id'] = $row_usuario['id'];
            $_SESSION['cpf'] = $cpf;
            $_SESSION['username'] = $row_usuario['username'];
            $_SESSION['nome'] = $nome;


            echo "1";


        } else {

            // Senha incorreta
            echo "2";

        }


    } else {

        // Usuário não encontrado
        echo "2";

    }

}