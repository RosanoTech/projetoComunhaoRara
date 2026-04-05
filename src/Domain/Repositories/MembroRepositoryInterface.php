<?php
// Interface MembroRepositoryInterface - Define o contrato para persistência de membros.
// Independe da implementação (PDO, MySQLi, etc.) Seguindo Dependency Inversion.

interface MembroRepositoryInterface {
    public function findByCpf(string $cpf): ?Membro;
    public function update(Membro $membro, array $dados): bool;
}
?>
