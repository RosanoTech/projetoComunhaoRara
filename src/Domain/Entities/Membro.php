<?php
// Entidade Membro - Representa o membro da igreja no sistema.
// Segue o princípio da Clean Architecture, mantendo as regras de negócio puras.

class Membro {
    public ?int $id;
    public string $cpf;
    public string $email;
    public string $nome;

    public function __construct(?int $id, string $cpf, string $email, string $nome) {
        $this->id = $id;
        $this->cpf = $cpf;
        $this->email = $email;
        $this->nome = $nome;
    }
}
?>
