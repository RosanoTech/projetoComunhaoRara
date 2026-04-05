<?php
// Interface TokenRepositoryInterface - Define o contrato para persistência de tokens.

interface TokenRepositoryInterface {
    public function save(AcessoToken $token): bool;
    public function findByToken(string $tokenString): ?AcessoToken;
    public function invalidate(string $tokenString): bool;
}
?>
