<?php
// PDOTokenRepository - Gerencia os tokens no banco de dados.

require_once __DIR__ . '/../../Domain/Entities/AcessoToken.php';
require_once __DIR__ . '/../../Domain/Repositories/TokenRepositoryInterface.php';

class PDOTokenRepository implements TokenRepositoryInterface {
    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function save(AcessoToken $token): bool {
        $sql = "INSERT INTO tokens_acesso (cpf, token, expira_em) VALUES (?, ?, ?)";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            $token->cpf,
            $token->token,
            $token->expiraEm->format('Y-m-d H:i:s')
        ]);
    }

    public function findByToken(string $tokenString): ?AcessoToken {
        $sql = "SELECT * FROM tokens_acesso WHERE token = ? AND usado = 0 AND expira_em > NOW()";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$tokenString]);
        $dados = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$dados) return null;

        return new AcessoToken(
            $dados['cpf'], 
            $dados['token'], 
            new DateTime($dados['expira_em']), 
            (bool)$dados['usado']
        );
    }

    public function invalidate(string $tokenString): bool {
        $sql = "UPDATE tokens_acesso SET usado = 1 WHERE token = ?";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$tokenString]);
    }
}
?>
