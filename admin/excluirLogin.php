<?php
require_once __DIR__ . '/../config/auth.php';

header('Content-Type: text/plain; charset=utf-8');

ini_set('display_errors', 0);
error_reporting(0);

// Precisa estar logado
exigeLogin();

try {

    include_once(__DIR__ . "/../config/conexao.php");

    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;

    if ($id <= 0) {
        echo "0";
        exit;
    }

    // Só o Master exclui, e nunca o próprio login
    if (!podeExcluirLogin($id)) {
        http_response_code(403);
        echo "0";
        exit;
    }

    $stmt = $pdo->prepare("DELETE FROM login WHERE id = :id");
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
    $stmt->execute();

    echo ($stmt->rowCount() > 0) ? "3" : "0";

} catch (Throwable $e) {
    error_log("Erro excluirLogin.php: " . $e->getMessage());
    echo "0";
}

exit;