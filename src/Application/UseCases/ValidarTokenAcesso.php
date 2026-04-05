<?php
// ValidarTokenAcesso - Caso de Uso para verificar se o token é válido.

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class ValidarTokenAcesso {
    private TokenRepositoryInterface $tokenRepo;
    private string $chaveSecreta;

    public function __construct(TokenRepositoryInterface $tokenRepo, string $chaveSecreta) {
        $this->tokenRepo = $tokenRepo;
        $this->chaveSecreta = $chaveSecreta;
    }

    public function executar(string $tokenString): ?AcessoToken {
        try {
            // 1. Tenta decodificar o token com a chave secreta
            $decoded = JWT::decode($tokenString, new Key($this->chaveSecreta, 'HS256'));
            
            // 2. Busca no banco de dados para garantir que não foi usado
            $tokenEntity = $this->tokenRepo->findByToken($tokenString);
            
            if ($tokenEntity && $tokenEntity->isValido()) {
                return $tokenEntity;
            }

            return null;
        } catch (Exception $e) {
            // Token inválido (ex: assinatura incorreta, expirado, etc)
            return null;
        }
    }
}
?>
