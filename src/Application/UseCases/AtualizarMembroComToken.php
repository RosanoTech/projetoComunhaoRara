<?php
// AtualizarMembroComToken - Caso de Uso para salvar dados e invalidar token.

class AtualizarMembroComToken {
    private MembroRepositoryInterface $membroRepo;
    private TokenRepositoryInterface $tokenRepo;

    public function __construct(MembroRepositoryInterface $membroRepo, TokenRepositoryInterface $tokenRepo) {
        $this->membroRepo = $membroRepo;
        $this->tokenRepo = $tokenRepo;
    }

    public function executar(string $tokenString, array $dados): bool {
        // 1. Busca membro pelo CPF do token
        $membro = $this->membroRepo->findByCpf($dados['cpf']);
        if (!$membro) return false;

        // 2. Atualiza dados do membro
        if (!$this->membroRepo->update($membro, $dados)) return false;

        // 3. Invalida o token (Burn the token)
        return $this->tokenRepo->invalidate($tokenString);
    }
}
?>
