<?php
    header("Access-Control-Allow-Origin: *");
    header("Access-Control-Allow-Methods: GET, PUT, POST, DELETE");
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Formulário - Comunhão Rara</title>

    <link rel="icon" type="image/png" href="../assets/image_logo2.jpeg" />

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css" />

    <link rel="stylesheet" href="../css/cadastromembros.css" />
</head>

<body>

    <h1 class="h1_2">Por favor, responda o formulário abaixo</h1>

    <form id="form-membros" novalidate>
        <div class="form-section">

            <h2>Informações Pessoais</h2>

            <label>CPF:</label>
            <input type="text" id="cpf" name="cpf" required/>

            <label>Nome completo:</label>
            <input type="text" id="nome" name="nome" required />

            <label>Data de nascimento:</label>
            <input type="text" id="data_nascimento" name="data_nascimento" class="form-control" placeholder="DD/MM/AAAA" maxlength="10" required>

            <label>Gênero:</label>
            <select id="genero" name="genero" required>
                <option value="masculino">Masculino</option>
                <option value="feminino">Feminino</option>
            </select>

            <label>CEP:</label>
            <input type="text" id="cep" name="cep" required/>

            <label>Rua:</label>
            <input type="text" id="rua" name="rua" />

            <label>Número:</label>
            <input type="text" id="numero" name="numero" />

            <label>Bairro:</label>
            <input type="text" id="bairro" name="bairro" />

            <label>Cidade:</label>
            <input type="text" id="cidade" name="cidade" />

            <label>Estado:</label>
            <input type="text" id="estado" name="estado" />

            <label>Complemento:</label>
            <input type="text" id="comp" name="complemento" />

            <label>Telefone:</label>
            <input type="tel" id="numero_telefone" name="numero_telefone" />

            <label>Estado civil:</label>
            <select id="estado_civil" name="estado_civil" required>
                <option value="casado">Casado(a)</option>
                <option value="solteiro">Solteiro(a)</option>
                <option value="viuvo">Viúvo(a)</option>
                <option value="outro">Outros</option>
            </select>

            <!-- Editar depois do Fábio informar os dados certos-->

            <label for="celula">Qual é seu CG?</label>
            <select id="celula" name="celula" required>
                <option value="">Carregando...</option>
            </select>


            <label>Tem filhos?</label>
            <select id="tem_filhos" name="tem_filhos" required>
                <option value="sim">Sim</option>
                <option value="nao">Não</option>
            </select>

            <div id="quantos-filhos-div" style="display:none;">
                <label>Quantos?</label>
                <input type="number" id="quantos" name="quantos" min="0" />
            </div>

            <label>Já fez o Avançai?</label>
            <select id="avancai" name="avancai" required>
                <option value="sim">Sim</option>
                <option value="nao">Não</option>
            </select>

            <label>Já passou pelo gabinete?</label>
            <select id="gabinete" name="gabinete" required>
                <option value="sim">Sim</option>
                <option value="nao">Não</option>
            </select>

            <label>Email:</label>
            <input type="email" id="email" name="email" required />

            <button type="button" class="botao-gradiente" onclick="salvar()">
                Enviar Cadastro
            </button>
        </div>
    </form>

    <footer class="site-footer fade-in">
        © 2025 Comunhão Rara - Todos os direitos reservados.<br>
        <small style="color: #ff4444;">
            Desenvolvido por <a href="https://github.com/RosanoTech" target="_blank" style="color: #ff7777; text-decoration: none;">Gustavo Rosano</a>
        </small>
    </footer>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/moment@2.29.1/moment.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/pt.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="../js/cadastroMembros.js"></script>

    <div class="modal fade" id="minhaModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content custom-modal">
                <div class="modal-header">
                    <h5 class="modal-title">Cadastro enviado!</h5>
                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                </div>
                <div class="modal-body">
                    Dados salvos com sucesso.
                </div>
                <div class="modal-footer">
                    <button class="btn-fechar" data-dismiss="modal">Fechar</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="minhaModal2" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content custom-modal2">
                <div class="modal-header">
                    <h5 class="modal-title">Erro</h5>
                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                </div>
                <div class="modal-body">
                    Erro ao cadastrar.
                </div>
                <div class="modal-footer">
                    <button class="btn-fechar2" data-dismiss="modal">Fechar</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="minhaModal3" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content custom-modal3">
                <div class="modal-header">
                    <h5 class="modal-title">Campos obrigatórios</h5>
                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                </div>
                <div class="modal-body">
                    Preencha CPF, Data de nascimento, Nome, Telefone, Email e Informe seu CG
                </div>
                <div class="modal-footer">
                    <button class="btn-fechar3" data-dismiss="modal">Fechar</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="mostrarModalCpfDuplicado" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content custom-modal2">
                <div class="modal-header">
                    <h5 class="modal-title">CPF já cadastrado</h5>
                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                </div>
                <div class="modal-body">
                    Deseja editar?
                </div>
                <div class="modal-footer">
                    <button class="btn-nao4" data-dismiss="modal">Não</button>
                    <button class="btn-sim4">Sim</button>
                </div>
            </div>
        </div>
    </div>

</body>
</html>