<?php
// Página de Validação e Formulário (editarDadosMembro.php)
// Esta página valida o token JWT e, se válido, exibe o formulário de edição.

// --- CONFIGURAÇÕES E DEPENDÊNCIAS ---
require_once '../vendor/autoload.php';
require_once '../config/conexao.php';

// Importando as classes da nossa Arquitetura Limpa
require_once '../src/Domain/Entities/Membro.php';
require_once '../src/Domain/Entities/AcessoToken.php';
require_once '../src/Domain/Repositories/TokenRepositoryInterface.php';
require_once '../src/Domain/Repositories/MembroRepositoryInterface.php';
require_once '../src/Infrastructure/Persistence/PDOTokenRepository.php';
require_once '../src/Infrastructure/Persistence/PDOMembroRepository.php';
require_once '../src/Application/UseCases/ValidarTokenAcesso.php';

$token_url = $_GET['token'] ?? '';
$chave_secreta = "SoftwareHouse_Jatai_2026_editar_membros_igreja_rara_comunhao_JWT_Gustavo";

// --- VALIDANDO TOKEN ---
$tokenRepo = new PDOTokenRepository($pdo);
$membroRepo = new PDOMembroRepository($pdo);
$validador = new ValidarTokenAcesso($tokenRepo, $chave_secreta);

// Tenta validar o token e obter a entidade
$tokenValidado = $validador->executar($token_url);

if (!$tokenValidado) {
    die("<h1>Ops! Este link de acesso é inválido, expirou ou já foi utilizado.</h1>");
}

// Se o token for válido, buscamos os dados do membro para preencher o formulário
$membro = $membroRepo->findByCpf($tokenValidado->cpf);
//echo "CPF " . $tokenValidado->cpf;
if (!$membro) {
    die("<h1>Membro não encontrado para este token.</h1>");
}

// Carregando dados completos do membro para preencher o formulário (exemplo simplificado)
// No sistema real, você buscaria todos os campos da tabela membros.
$stmt = $pdo->prepare("SELECT * FROM membros WHERE id = ?");
$stmt->execute([$membro->id]);
$dadosMembro = $stmt->fetch(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Atualizar Meus Dados - Comunhão Rara</title>
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/cadastromembros.css">
</head>

<body>
    <div class="container mt-5">
        <h1 class="h1_2">Olá, <?= htmlspecialchars($dadosMembro['nome']) ?>!</h1>
        <p class="text-center">Atualize suas informações abaixo:</p>

        <form id="formAtualizar" class="form-section">
            <input type="hidden" name="id" value="<?= $dadosMembro['id'] ?>">
            <input type="hidden" name="cpf" value="<?= $dadosMembro['cpf'] ?>">
            <input type="hidden" name="token_utilizado" value="<?= $token_url ?>">

            <div class="form-group">
                <label>Nome Completo:</label>
                <input type="text" name="nome" class="form-control" value="<?= htmlspecialchars($dadosMembro['nome']) ?>" required>
            </div>

            <div class="form-group">
                <label>Data de Nascimento:</label>
                <input type="text" name="data_nascimento" class="form-control" value="<?= htmlspecialchars($dadosMembro['data_nascimento']) ?>" required>
            </div>

            <div class="form-group">
                <label>Gênero:</label>
                <select name="genero" class="form-control">
                    <option value="masculino" <?= $dadosMembro['genero'] == 'masculino' ? 'selected' : '' ?>>Masculino</option>
                    <option value="feminino" <?= $dadosMembro['genero'] == 'feminino' ? 'selected' : '' ?>>Feminino</option>
                </select>
            </div>

            <div class="form-group">
                <label>Email:</label>
                <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($dadosMembro['email']) ?>" required>
            </div>

            <div class="form-group">
                <label>Telefone:</label>
                <input type="text" name="numero_telefone" class="form-control" value="<?= htmlspecialchars($dadosMembro['numero_telefone']) ?>">
            </div>

            <hr>
            <h4>Endereço</h4>
            <div class="form-row">
                <div class="col-md-4">
                    <label>CEP:</label>
                    <input type="text" name="cep" class="form-control" value="<?= htmlspecialchars($dadosMembro['cep']) ?>">
                </div>
                <div class="col-md-8">
                    <label>Rua:</label>
                    <input type="text" name="rua" class="form-control" value="<?= htmlspecialchars($dadosMembro['rua']) ?>">
                </div>
            </div>

            <div class="form-row mt-2">
                <div class="col-md-4">
                    <label>Bairro:</label>
                    <input type="text" name="bairro" class="form-control" value="<?= htmlspecialchars($dadosMembro['bairro']) ?>">
                </div>
                <div class="col-md-4">
                    <label>Cidade:</label>
                    <input type="text" name="cidade" class="form-control" value="<?= htmlspecialchars($dadosMembro['cidade']) ?>">
                </div>
                <div class="col-md-4">
                    <label>Estado:</label>
                    <input type="text" name="estado" class="form-control" value="<?= htmlspecialchars($dadosMembro['estado']) ?>">
                </div>
            </div>

            <div class="form-row mt-2">
                <div class="col-md-4">
                    <label>Número:</label>
                    <input type="text" name="numero" class="form-control" value="<?= htmlspecialchars($dadosMembro['numero']) ?>">
                </div>
                <div class="col-md-8">
                    <label>Complemento:</label>
                    <input type="text" name="complemento" class="form-control" value="<?= htmlspecialchars($dadosMembro['complemento']) ?>">
                </div>
            </div>

            <hr>
            <div class="form-row">
                <div class="col-md-6">
                    <label>Estado Civil:</label>
                    <select name="estado_civil" class="form-control">
                        <option value="casado" <?= $dadosMembro['estado_civil'] == 'casado' ? 'selected' : '' ?>>Casado(a)</option>
                        <option value="solteiro" <?= $dadosMembro['estado_civil'] == 'solteiro' ? 'selected' : '' ?>>Solteiro(a)</option>
                        <option value="viuvo" <?= $dadosMembro['estado_civil'] == 'viuvo' ? 'selected' : '' ?>>Viúvo(a)</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label>Tem filhos?</label>
                    <select name="tem_filhos" class="form-control">
                        <option value="sim" <?= $dadosMembro['tem_filhos'] == 'sim' ? 'selected' : '' ?>>Sim</option>
                        <option value="nao" <?= $dadosMembro['tem_filhos'] == 'nao' ? 'selected' : '' ?>>Não</option>
                    </select>
                </div>
                <div class="col-md-6"><label>Já fez o Avançai?</label>
                    <select id="avancai" name="avancai" required>
                        <option value="sim" <?= $dadosMembro['avancai'] == 'sim' ? 'selected' : '' ?>>Sim</option>
                        <option value="nao" <?= $dadosMembro['avancai'] == 'nao' ? 'selected' : '' ?>>Não</option>
                    </select>
                </div>
            </div>



            <div class="mt-4 text-center">
                <button type="submit" class="btn btn-success btn-lg">Finalizar e Salvar Dados</button>
            </div>
        </form>
    </div>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        const cpf = <?php echo json_encode($tokenValidado->cpf); ?>;
        console.log(cpf);
        
    </script>
    
    <script>
        $('#formAtualizar').on('submit', function(e) {
            e.preventDefault();
            const dados = $(this).serialize();

            $.ajax({
                url: 'salvar_final.php',
                method: 'POST',
                data: dados,
                // dataType: 'json',
                success: function(res) {
                    if (res == '3') {
                        Swal.fire('Sucesso!', 'Seus dados foram salvos e o link de acesso foi desativado.', 'success')
                            .then(() => {
                                window.location.href = '../index.php'; // Redireciona para o início
                            });
                    } else {
                        Swal.fire('Erro!', 'Ocorreu um erro ao salvar os dados.', 'error');
                    }
                },
                error: function() {
                    Swal.fire('Erro!', 'Falha de comunicação com o servidor.', 'error');
                }
            });
        });
    </script>

</body>

</html>