<?php

session_start();

include_once '../config/conexao.php';

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

if (empty($username) || empty($password)) {

    echo '3';

} else {

    // Busca usuário pelo username (agora com o perfil)
    $query_usuario = "
        SELECT id, cpf, username, password, perfil
        FROM login
        WHERE username = :username
        LIMIT 1
    ";

    $stmt = $pdo->prepare($query_usuario);
    $stmt->execute([
        ':username' => $username
    ]);

    if ($stmt->rowCount() != 0) {

        $row_usuario = $stmt->fetch(PDO::FETCH_ASSOC);

        // Validação da senha criptografada
        if (password_verify($password, $row_usuario['password'])) {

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

            if ($getNome->rowCount() > 0) {
                $row_usuario2 = $getNome->fetch(PDO::FETCH_ASSOC);
                $nome = $row_usuario2['nome'];
            } else {
                $nome = null;
            }

            // Criação da sessão do usuário
            session_regenerate_id(true);
            $_SESSION['id'] = $row_usuario['id'];
            $_SESSION['cpf'] = $cpf;
            $_SESSION['username'] = $row_usuario['username'];
            $_SESSION['nome'] = $nome;
            $_SESSION['perfil'] = (int) $row_usuario['perfil'];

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