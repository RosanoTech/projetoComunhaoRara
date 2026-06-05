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
    <script src="../js/jwtCarregaDados.js"></script>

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






 EDITAR.PHP


 <?php
header('Access-Control-Allow-Origin: *');
header("Access-Control-Allow-Methods: GET,PUT,POST,DELETE");
header('Content-Type: application/json; charset=utf-8');

ini_set('display_errors', 0);
error_reporting(0);

session_start();
ob_start();

include_once '../config/conexao.php';

/*
id=13&nome=Calebe%20Andr%C3%A9%20Igor%20Castro&data_nascimento=2025-09-15&cpf=499.417.288&genero=masculino&cep=79815-356&rua=Rua%20Gislaine%20Rasselen%20Chaves&numero=65&complemento=Casa&bairro=Jardim%20Syria%20Rasselen&cidade=Dourados&estado=MS&estado_civil=casado&tem_filhos=nao&quantos=5&avancai=sim&gabinete=sim&telefone=(11)%209888444601&email=calebe-castro88%40yogoothies.com.br
*/ 
// Pega os dados enviados pelo formulário
// o SPost vem do front, nomes do html: name, id etc...
$id = $_POST["id"];
$cpf = $_POST["cpf"] ?? null;
$nome = $_POST["nome"] ?? null;
$datanascimento = $_POST["data_nascimento"] ?? null;
$genero = $_POST["genero"];
$cep = $_POST["cep"] ?? null;
$rua = $_POST["rua"] ?? null;
$bairro = $_POST["bairro"] ?? null;
$cidade = $_POST["cidade"] ?? null;
$estado = $_POST["estado"] ?? null;
$numero = $_POST["numero"] ?? null;
$complemento = $_POST["complemento"] ?? null;
$telefone = $_POST["telefone"] ?? null;
$estado_civil = $_POST["estado_civil"];
$filhos = $_POST ["tem_filhos"];
$quantos = $_POST ["quantos"] ?? null;
$avancai = $_POST ["avancai"];
$gabinete= $_POST["gabinete"];
$email = $_POST["email"] ?? null;


// Validação de campos obrigatórios
if ( empty($cpf) || empty($nome) || empty($datanascimento) || empty($email)
    || empty($telefone) || empty($numero) || empty($bairro)
    || empty($cep) || empty($cidade) || empty($estado) || empty($complemento)) {

    echo json_encode('1'); // campos obrigatórios faltando
    exit;
} else {
// aqui os nomes tem que ser igual aos nomes que está na  tabela do banco de dados
    $sql = "UPDATE membros SET
                cpf=?, nome=?, data_nascimento=?, genero=?,
                cep=?,rua=?, bairro=?,cidade=?,estado=?,numero=?, complemento=?, numero_telefone=?,
                estado_civil=?, tem_filhos=?, quantos=?, avancai=?,gabinete=?,email=?
            WHERE id=?";
    
    $stmt = $pdo->prepare($sql);
    // Os nomes tem que ser igual ao que eu declarei no php
    $stmt->execute([
        $cpf, $nome, $datanascimento,
        $genero, $cep, $rua , $bairro, $cidade, $estado, $numero, $complemento, $telefone,
        $estado_civil, $filhos, $quantos, $avancai, $gabinete, $email, $id
    ]);

    if ($stmt->rowCount() > 0) {
        echo json_encode('3'); // sucesso
    } else {
        echo json_encode('2'); // erro ou sem alteração
    }
}





<div class="modal fade" id="modalEditar" tabindex="-1" role="dialog" aria-labelledby="modalEditarLabel">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:#fff;">&times;</span></button>
                    <h4 class="modal-title" id="modalEditarLabel" style="color: #ff4444;">Editar Membro</h4>
                </div>
                <form id="form-membros" onsubmit="event.preventDefault(); editarDadosUsuario();">
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="editNome">Nome</label>
                            <input type="text" class="form-group form-control" id="editNome" name="nome" required>
                        </div>
                        <div class="form-group">
                            <label for="editCpf">CPF</label>
                            <input type="text" class="form-control" id="editCpf" name="cpf" required>
                        </div>
                        <div class="form-group">
                            <label for="editTelefone">Telefone</label>
                            <input type="text" class="form-control" id="editTelefone" name="telefone">
                        </div>
                        <div class="form-group">
                            <label for="editCEP">CEP</label>
                            <input type="text" class="form-control" id="editCEP" name="cep">
                        </div>
                        <div class="form-group">
                            <label for="editRua">Rua</label>
                            <input type="text" class="form-control" id="editRua" name="rua">
                        </div>
                        <div class="form-group">
                            <label for="editBairro">Bairro</label>
                            <input type="text" class="form-control" id="editBairro" name="bairro">
                        </div>
                        <div class="form-group">
                            <label for="editCidade">Cidade</label>
                            <input type="text" class="form-control" id="editCidade" name="cidade">
                        </div>
                        <div class="form-group">
                            <label for="editEstado">Estado</label>
                            <input type="text" class="form-control" id="editEstado" name="estado">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-danger" onclick="editarDadosUsuario()">Salvar Alterações</button>
                    </div>
                </form>
            </div>
        </div>
    </div>