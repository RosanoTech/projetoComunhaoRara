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

            <label>Nome completo:</label>
            <input type="text" id="nome" name="nome" required />

            <label>Telefone:</label>
            <input type="tel" id="numero_telefone" name="numero_telefone" />

            <h2>Endereço</h2>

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

            <label for="celula">Qual é a célula?</label>
            <select id="celula" name="celula" required>
                <option value="">Carregando...</option>
            </select>

            <button type="button" class="botao-gradiente" onclick="salvarMembro()">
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
    <script src="../js/cadastroConvertidos.js"></script>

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
                    Preencha Nome, Telefone e CEP
                </div>
                <div class="modal-footer">
                    <button class="btn-fechar3" data-dismiss="modal">Fechar</button>
                </div>
            </div>
        </div>
    </div>


</body>
</html>