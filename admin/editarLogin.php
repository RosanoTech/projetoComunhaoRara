
<?php

session_start();

header('Content-Type: text/plain; charset=utf-8');

try {

    // CONEXÃO
    include_once("../config/conexao.php");

    if (!isset($pdo)) {
        throw new Exception("Conexão PDO não encontrada.");
    }

    // RECEBE OS DADOS
    $id = intval($_POST['id'] ?? 0);
    $cpf = trim($_POST['cpf'] ?? '');
    $senha = $_POST['senha'] ?? '';
    $perfil = intval($_POST['perfil'] ?? 0);

    // VALIDAÇÃO
    if ($id <= 0 || $cpf === '' || $senha === '' || $perfil <= 0) {
        throw new Exception("Dados inválidos: ID, CPF, senha ou perfil.");
    }

    // HASH DA SENHA
    $senhaHash = password_hash($senha, PASSWORD_BCRYPT);

    if ($senhaHash === false) {
        throw new Exception("Erro ao criptografar senha.");
    }

    // SQL
    $sql = "UPDATE login SET
                cpf = :cpf,
                `password` = :senha,
                perfil = :perfil,
                `update` = NOW()
            WHERE id = :id";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':cpf' => $cpf,
        ':senha' => $senhaHash,
        ':perfil' => $perfil,
        ':id' => $id
    ]);

    echo "3";

} catch (Throwable $e) {

    error_log("ERRO editarLogin.php: " . $e->getMessage());

    // TEMPORÁRIO: MOSTRA O ERRO PARA DIAGNÓSTICO
    echo "ERRO PHP: " . $e->getMessage();

}

exit;



?>
