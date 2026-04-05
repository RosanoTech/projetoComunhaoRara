<?php
// Entidade AcessoToken - Representa o token de acesso para edição.
// Inclui regras básicas de validação de expiração.

class AcessoToken {
    public string $cpf;
    public string $token;
    public DateTime $expiraEm;
    public bool $usado;

    public function __construct(string $cpf, string $token, DateTime $expiraEm, bool $usado = false) {
        $this->cpf = $cpf;
        $this->token = $token;
        $this->expiraEm = $expiraEm;
        $this->usado = $usado;
    }

    public function isValido(): bool {
        $agora = new DateTime();
        return !$this->usado && $this->expiraEm > $agora;
    }
}
?>
