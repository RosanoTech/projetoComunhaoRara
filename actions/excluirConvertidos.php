<?php
require_once __DIR__ . '/../config/auth.php'; // já inicia a sessão

// Só Master e Pleno podem excluir convertidos
exigeGerenciar();

header('Access-Control-Allow-Origin: *');

// Conexão com o banco
require_once __DIR__ . '/../config/conexao.php';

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