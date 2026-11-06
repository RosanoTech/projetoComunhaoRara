<?php
session_start();

// Bloqueia acesso se não estiver logado
//if (empty($_SESSION['id']) || empty($_SESSION['nome'])) {
    //header("Location: ../excluir.php");
   // exit;
//}

header('Access-Control-Allow-Origin: *');

// Conexão com o banco
require_once '../config/conexao.php'; // sem acento

$id = $_POST["id"];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!isset($_POST['id'])) {
        echo '4'; // ID não enviado
        exit;
    }

    $id = (int) $_POST['id'];

    try {
        $sql = "DELETE FROM convertidos WHERE id=?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id]);

        echo $stmt->rowCount() > 0 ? '3' : '2';
    } catch (PDOException $e) {
        echo '2'; // erro no banco
    }

} else {
    echo '4'; // Método não permitido
}
