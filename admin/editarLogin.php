<?php
require_once __DIR__ . '/../config/auth.php';

header('Content-Type: text/plain; charset=utf-8');

ini_set('display_errors', 0);
error_reporting(0);

// Precisa estar logado
exigeLogin();

try {

    include_once(__DIR__ . "/../config/conexao.php");

    if (!isset($pdo)) {
        throw new Exception("Conexão PDO não encontrada.");
    }

    $id     = intval($_POST['id'] ?? 0);
    $senha  = $_POST['senha'] ?? '';
    $perfil = intval($_POST['perfil'] ?? 0);

    if ($id <= 0 || $senha === '') {
        throw new Exception("Dados inválidos: ID ou senha.");
    }

    // Todos alteram a própria senha. Só o Master altera a de outros.
    if (!podeEditarLogin($id)) {
        http_response_code(403);
        echo "0";
        exit;
    }

    if (podeMudarPerfil($id)) {
        // Master editando OUTRO login: pode escolher o perfil
        if (!in_array($perfil, [PERFIL_PLENO, PERFIL_OPERADOR, PERFIL_MASTER], true)) {
            throw new Exception("Perfil inválido.");
        }
    } else {
        // Ninguém muda o próprio perfil: mantém o que está no banco
        $st = $pdo->prepare("SELECT perfil FROM login WHERE id = ?");
        $st->execute([$id]);
        $perfilBanco = $st->fetchColumn();

        if ($perfilBanco === false) {
            throw new Exception("Login não encontrado.");
        }
        $perfil = (int) $perfilBanco;
    }

    $senhaHash = password_hash($senha, PASSWORD_BCRYPT);

    if ($senhaHash === false) {
        throw new Exception("Erro ao criptografar senha.");
    }

    $sql = "UPDATE login SET
                `password` = :senha,
                perfil = :perfil,
                `update` = NOW()
            WHERE id = :id";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':senha'  => $senhaHash,
        ':perfil' => $perfil,
        ':id'     => $id
    ]);

    echo "3";

} catch (Throwable $e) {
    error_log("ERRO editarLogin.php: " . $e->getMessage());
    echo "0";
}

exit;