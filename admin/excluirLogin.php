
<?php

session_start();

header('Content-Type: text/plain; charset=utf-8');

ini_set('display_errors', 0);
error_reporting(0);

// ======================================
// VERIFICA SESSÃO
// ======================================

if (empty($_SESSION['id']) && empty($_SESSION['nome'])) {
    echo "0";
    exit;
}

try {

    // ======================================
    // CONEXÃO COM BANCO
    // ======================================

    // Utilize aqui exatamente o mesmo caminho
    // que funcionou no seu editarLogin.php.

    include_once("../config/conexao.php");

    // ======================================
    // RECEBE O ID
    // ======================================

    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;

    if ($id <= 0) {
        echo "0";
        exit;
    }

    // ======================================
    // EXCLUI REGISTRO
    // ======================================

    $sql = "DELETE FROM login WHERE id = :id";

    $stmt = $pdo->prepare($sql);

    $stmt->bindValue(':id', $id, PDO::PARAM_INT);

    $stmt->execute();

    // ======================================
    // VERIFICA EXCLUSÃO
    // ======================================

    if ($stmt->rowCount() > 0) {

        echo "3";

    } else {

        echo "0";

    }

} catch (Throwable $e) {

    error_log("Erro excluirLogin.php: " . $e->getMessage());

    echo "0";

}

exit;

?>
