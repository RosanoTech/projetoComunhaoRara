<?php
// PDOMembroRepository - Implementação concreta para trabalhar com o banco de dados.

require_once __DIR__ . '/../../Domain/Entities/Membro.php';
require_once __DIR__ . '/../../Domain/Repositories/MembroRepositoryInterface.php';

class PDOMembroRepository implements MembroRepositoryInterface {
    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function findByCpf(string $cpf): ?Membro {
        // Remove caracteres especiais para busca
        $cpfLimpo = preg_replace('/\D/', '', $cpf);
        
        $sql = "SELECT id, cpf, email, nome FROM membros WHERE REPLACE(REPLACE(cpf, '.', ''), '-', '') = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$cpfLimpo]);
        $dados = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$dados) return null;

        return new Membro($dados['id'], $dados['cpf'], $dados['email'], $dados['nome']);
    }

    public function update(Membro $membro, array $dados): bool {
        // Implementação simplificada de update para a demonstração
        // Aqui deve conter todos os campos da tabela membros
        $sql = "UPDATE membros SET 
            nome = ?, 
            email = ?,
            data_nascimento = ?,
            genero = ?,
            cep = ?,
            rua = ?,
            bairro = ?,
            cidade = ?,
            estado = ?,
            numero = ?,
            complemento = ?,
            numero_telefone = ?,
            estado_civil = ?,
            celula = ?,
            tem_filhos = ?,
            quantos = ?,
            avancai = ?,
            gabinete = ?

        WHERE id = ?";

        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            $dados['nome'],
            $dados['email'],
            $dados['data_nascimento'],
            $dados['genero'],
            $dados['cep'],
            $dados['rua'],
            $dados['bairro'],
            $dados['cidade'],
            $dados['estado'],
            $dados['numero'],
            $dados['complemento'],
            $dados['numero_telefone'],
            $dados['estado_civil'],
            $dados['celula'],
            $dados['tem_filhos'],
            $dados['quantos'],
            $dados['avancai'],
            $dados['gabinete'],
            $membro->id
        ]);
    }
}
?>
