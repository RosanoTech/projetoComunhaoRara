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
//$stmt = $pdo->prepare("SELECT * FROM membros WHERE id = ?");
//$stmt->execute([$membro->id]);
//$dadosMembro = $stmt->fetch(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Atualizar Meus Dados - Comunhão Rara</title>
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/cadastromembros.css">
    <link rel="icon" type="image/png" href="../assets/image_logo2.jpeg" />
</head>

<body>
    <div class="container mt-5">
        <h1 class="h1_2" id="saudacaoNome">Olá!</h1>
        <p class="text-center">Atualize suas informações abaixo:</p>

        <form id="formAtualizar" class="form-section">
            <input type="hidden" name="id" id="inputId">
            <input type="hidden" name="cpf" id="inputCpf">
            <input type="hidden" name="token_utilizado" value="<?= $token_url ?>">
            <div class="form-group">
                <label>Nome Completo:</label>
                <input type="text" name="nome" class="form-control" required>
            </div>

            <div class="form-group">
                <label>Data de Nascimento:</label>
                <input type="text" name="data_nascimento" class="form-control" required>
            </div>

            <div class="form-group">
                <label>Gênero:</label>
                <select name="genero" class="form-control">
                    <option value="masculino">Masculino</option>
                    <option value="feminino">Feminino</option>
                </select>
            </div>

            <div class="form-group">
                <label>Email:</label>
                <input type="email" name="email" class="form-control" required>
            </div>

            <div class="form-group">
                <label>Telefone:</label>
                <input type="text" name="numero_telefone" class="form-control">
            </div>

            <hr>
            <h4>Endereço</h4>
            <div class="form-row">
                <div class="col-md-4">
                    <label>CEP:</label>
                    <input type="text" name="cep" class="form-control">
                </div>
                <div class="col-md-8">
                    <label>Rua:</label>
                    <input type="text" name="rua" class="form-control">
                </div>
            </div>

            <div class="form-row mt-2">
                <div class="col-md-4">
                    <label>Bairro:</label>
                    <input type="text" name="bairro" class="form-control">
                </div>
                <div class="col-md-4">
                    <label>Cidade:</label>
                    <input type="text" name="cidade" class="form-control">
                </div>
                <div class="col-md-4">
                    <label>Estado:</label>
                    <input type="text" name="estado" class="form-control">
                </div>
            </div>

            <div class="form-row mt-2">
                <div class="col-md-4">
                    <label>Número:</label>
                    <input type="text" name="numero" class="form-control">
                </div>
                <div class="col-md-8">
                    <label>Complemento:</label>
                    <input type="text" name="complemento" class="form-control">
                </div>
            </div>

            <hr>
            <div class="form-row">
                <div class="col-md-6">
                    <label>Estado Civil:</label>
                    <select name="estado_civil" class="form-control">
                        <option value="casado">Casado(a)</option>
                        <option value="solteiro">Solteiro(a)</option>
                        <option value="viuvo">Viúvo(a)</option>
                    </select>
                    
                </div>
                
                <div class="col-md-6">
                    <label>Qual é a celula?</label>
                    <select id="celula" name="celula" class="form-control" required>
                        <option value="">Carregando...</option>
                    </select>

                <div class="col-md-6">
                    <label>Tem filhos?</label>
                    <select  name="tem_filhos" class="form-control" id="editTemFilhos">
                        <option value="sim">Sim</option>
                        <option value="nao">Não</option>
                    </select>
                
                <div class="col-md-12" id="divQuantos" style="display:none; margin-top:15px;">
                            <label for="editquantos">Quantos:</label>
                            <input type="text" name="quantos" class="form-control" id="editquantos">
                        </div>

                </div>
                <div class="col-md-6">
                    <label>Já fez o Avançai?</label>
                    <select id="avancai" name="avancai" class="form-control" required>
                        <option value="sim">Sim</option>
                        <option value="nao">Não</option>
                    </select>
                </div>
            </div>

            <div class="col-md-6">
                            <label for="editGabinete">Gabinete?</label>
                            <select name="gabinete" class="form-control" id="editGabinete">
                                <option value="sim">Sim</option>
                                <option value="nao">Não</option>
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
    <script src="../js/jwtCarregaDados.js"></script>

    <script>
    $('#formAtualizar').on('submit', function(e) {
        e.preventDefault();

        // 1. Captura o campo da data de nascimento
        const inputData = $('input[name="data_nascimento"]');
        const dataPT = inputData.val(); // Ex: "09/01/2012"

        // Guarda a data original em PT-BR para restaurar depois se der erro
        const dataOriginal = dataPT; 

        // 2. Conversão de PT-BR (DD/MM/AAAA) para EN (AAAA-MM-DD)
        if (dataPT && dataPT.includes('/')) {
            const dataEN = dataPT.split('/').reverse().join('-'); // Vira "2012-01-09"
            inputData.val(dataEN); // Atualiza o input com o formato americano
        }

        // 3. Agora sim, serializa o formulário com a data já em inglês
        const dados = $(this).serialize();

        console.log(dados);

        $.ajax({
            url: 'salvar_final.php',
            method: 'POST',
            data: dados,
            success: function(res) {
                if (res == '3') {
                    Swal.fire('Sucesso!', 'Seus dados foram salvos e o link de acesso foi desativado.', 'success')
                        .then(() => {
                            window.location.href = '../index.php';
                        });
                } else {
                    Swal.fire('Erro!', 'Ocorreu um erro ao salvar os dados.', 'error');
                    // Se deu erro no servidor, volta a data para o padrão PT para o usuário não ver o formato quebrado
                    inputData.val(dataOriginal); 
                }
            },
            error: function() {
                Swal.fire('Erro!', 'Falha de comunicação com o servidor.', 'error');
                // Se falhou a requisição, volta a data para PT
                inputData.val(dataOriginal); 
            }
        }); 
    });

        function atualizarFilhos() {
            if ($('#editTemFilhos').val() === 'sim') {
                $('#divQuantos').show();
            } else {
                $('#divQuantos').hide();
            }
        }

        $('#editTemFilhos').on('change', atualizarFilhos);
    


</script>
</body>

</html>