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

    <h1 class="h1_2">Cadastrar Login</h1>

    <form id="form-membros" novalidate>
        <div class="form-section">

            <h2>Informações Pessoais</h2>

            <label>CPF:</label>
            <input type="text" id="cpf" name="cpf" required />

            <label>Senha:</label>
            <input type="password" id="senha" name="senha" required />

            <label for="" style="display:block; font-weight:normal;">
                <strong>Administrador Pleno:</strong> edita e exclui membros e convertidos e cria PDF. Pode criar apenas logins de Operador. Vê somente o próprio CPF e altera apenas a própria senha.
            </label>

            <label for="" style="display:block; font-weight:normal;">
                <strong>Operador:</strong> apenas visualiza membros e convertidos. Não edita, não exclui, não cria PDF e não cria logins. Vê somente o próprio CPF e altera apenas a própria senha.
            </label>

            <label for="perfil">Perfil:</label>
            <select style="color: black;" id="perfil" name="perfil" required>
                <option value="">Carregando...</option>
            </select>

            <button type="button" class="botao-gradiente" onclick="salvarPerfil()">
                Cadastrar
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
    <script src="../js/cadastroLogin.js"></script>

    <!-- Modal: sucesso -->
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

    <!-- Modal: erro -->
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

    <!-- Modal: campos obrigatórios -->
    <div class="modal fade" id="minhaModal3" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content custom-modal3">
                <div class="modal-header">
                    <h5 class="modal-title">Campos obrigatórios</h5>
                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                </div>
                <div class="modal-body">
                    Preencha CPF e Senha
                </div>
                <div class="modal-footer">
                    <button class="btn-fechar3" data-dismiss="modal">Fechar</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal: CPF duplicado -->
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