<?php

header('Access-Control-Allow-Origin: *');
header("Access-Control-Allow-Methods", 'GET,PUT,POST,DELETE');
header('Character-Encoding: utf-8');
header('Content-Type: text/html; charset=utf-8');

ini_set('display_errors', 0);
error_reporting(0);

session_start();
require_once __DIR__ . '/../config/auth.php';

if (empty($_SESSION['id']) && empty($_SESSION['nome'])) {
    header("Location: ../login.php");
    exit;
}

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Painel Admin - Cadastro de Membros</title>

    <link rel="icon" type="image/jpeg" href="../assets/image_logo2.jpeg" />

    <link rel="stylesheet" href="../css/cadastromembros.css">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css" />
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.28/jspdf.plugin.autotable.min.js"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #111;
            color: #eee;
            margin: 0;
            padding: 20px;
        }

        h1 {
            text-align: center;
            color: #ff4444;
            margin-bottom: 30px;
            text-shadow: 0 0 6px rgba(255, 68, 68, 0.4);
        }

        .img-edit {
            width: 120px;
            margin: 0 auto 20px;
        }

        .img-edit img {
            width: 100%;
        }

        .top-bar {
            display: flex;
            flex-direction: column;
            align-items: center;
            margin-bottom: 20px;
        }

        .search-bar input {
            width: 100%;
            max-width: 420px;
            padding: 12px;
            background: #1f1f1f;
            color: #fff;
            border: 1px solid #444;
            border-radius: 6px;
        }

        .action-buttons {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-bottom: 20px;
            flex-wrap: wrap;
            align-items: center;
        }

        .create-btn {
            background-color: #420a0a;
            color: white;
            padding: 10px 18px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            transition: background 0.3s;
            text-decoration: none;
            display: inline-block;
        }

        .create-btn:hover {
            background-color: #5a0f0f;
            color: white;
            text-decoration: none;
        }

        .btn-sair {
            background-color: #6c0a0a;
            color: white;
            padding: 10px 18px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            transition: background 0.3s;
        }

        .btn-sair:hover {
            background-color: #8a0d0d;
        }

        /* ======================================================== */
        /* 🛠️ CORREÇÃO E ESTILIZAÇÃO COMPLETA DA TABELA DARK         */
        /* ======================================================== */
        
        .table-container {
            margin-top: 20px;
            background: #1b1b1b;
            padding: 10px;
            border-radius: 8px;
        }

        table#tabelaMembros {
            width: 100% !important;
            background: #1b1b1b !important;
            border-collapse: collapse !important;
            margin: 0 auto !important;
        }

        th {
            background-color: #ff4444 !important;
            color: white !important;
            border: none !important;
            padding: 12px 10px !important;
        }

        /* Neutraliza o fundo branco/cinza que o DataTables injeta nas linhas (.odd e .even) */
        table#tabelaMembros tbody tr.odd,
        table#tabelaMembros tbody tr.even,
        table#tabelaMembros tbody tr {
            background-color: #1b1b1b !important;
            background: #1b1b1b !important;
            color: #eee !important;
            border-bottom: 1px solid #2b2b2b !important;
        }

        /* Garante visibilidade e contraste para textos secundários ou opacos dentro das linhas */
        table#tabelaMembros tbody tr td {
            color: #eee !important;
            padding: 12px 10px !important;
            vertical-align: middle !important;
        }

        /* Adiciona um efeito suave de hover ao passar o mouse nas linhas */
        table#tabelaMembros tbody tr:hover,
        table#tabelaMembros tbody tr.odd:hover,
        table#tabelaMembros tbody tr.even:hover {
            background-color: #252525 !important;
            background: #252525 !important;
        }

        /* Customiza os elementos nativos gerados pelo DataTables (paginação, info) */
        .dataTables_wrapper .dataTables_info,
        .dataTables_wrapper .dataTables_paginate,
        .dataTables_wrapper .dataTables_length {
            color: #eee !important;
            margin-top: 15px;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button {
            color: #eee !important;
            border-radius: 4px;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button.current {
            background: #ff4444 !important;
            color: white !important;
            border: 1px solid #ff4444 !important;
        }

        /* Oculta o campo de busca padrão duplicado do plugin (já que você usa o seu personalizado) */
        .dataTables_wrapper .dataTables_filter {
            display: none !important;
        }

        /* ======================================================== */

        /* Estilos customizados para o modal combinar com o tema dark */
        .modal-content {
            background-color: #1f1f1f;
            color: #fff;
            border: 1px solid #444;
        }
        .modal-header {
            border-bottom: 1px solid #444;
        }
        .modal-footer {
            border-top: 1px solid #444;
        }
        .modal-body .form-control,
        .modal-body input,
        .modal-body select {
            background-color: #2b2b2b;
            color: #fff;
            border: 1px solid #555;
            box-shadow: none;
        }
        .modal-body .form-control:focus,
        .modal-body input:focus,
        .modal-body select:focus {
            background-color: #333;
            color: #fff;
        }
        .modal-body select option {
            background-color: #2b2b2b;
            color: #fff;
        }
        /* Modo VISUALIZAR (campos travados) no tema escuro */
        .modal-body .form-control[disabled],
        .modal-body .form-control[readonly],
        .modal-body input[disabled],
        .modal-body select[disabled] {
            background-color: #242424;
            color: #ddd;
            -webkit-text-fill-color: #ddd;
            border: 1px solid #444;
            opacity: 1;
            cursor: default;
        }
        .modal-body label {
            color: #ccc;
        }

        footer {
            text-align: center;
            margin-top: 40px;
            padding: 20px 0;
        }

/* =====================================
   DASHBOARD
===================================== */

.dashboard {
    margin-top: 40px;
    margin-bottom: 40px;
}

.dashboard h2 {
    text-align: center;
    color: #ff4444;
    margin-bottom: 25px;
    font-size:38px;
    font-weight:bold;
}

.grafico-card{

    background:#1b1b1b;

    border:1px solid #2f2f2f;

    border-radius:12px;

    padding:20px;

    transition:.25s;

    box-shadow:0 6px 20px rgba(0,0,0,.35);

}

.grafico-card:hover{

    transform:translateY(-3px);

    border-color:#ff4444;

    box-shadow:0 8px 25px rgba(255,68,68,.18);

}


.grafico-card canvas{

    width:100% !important;

    height:250px !important;

}

.legenda-avancai{

    margin-top:25px;

}

.linha-legenda{

    display:flex;

    justify-content:space-between;

    align-items:center;

    padding:12px 5px;

    border-bottom:1px solid #333;

    color:#fff;

    font-size:16px;

}

.bolinha{

    width:14px;

    height:14px;

    border-radius:50%;

    display:inline-block;

    margin-right:10px;

}

.verde{

    background:#2ecc71;

}

.vermelha{

    background:#e74c3c;

}

.graficos-grid{

    display:grid;

    grid-template-columns:repeat(2,1fr);

    gap:30px;

    align-items:start;

}

@media (max-width:768px){

    .graficos-grid{

        grid-template-columns:1fr;

        gap:20px;

    }

}

@media (max-width:768px){

    .grafico-card canvas{

        height:200px !important;

    }

}

.site-footer{

    margin-top:70px;

    padding:35px 20px;

    text-align:center;

    border-top:1px solid #333;

    background:#181818;

    color:#9d9d9d;

}

.site-footer small{

    display:block;

    margin-top:8px;

    font-size:13px;

}

.site-footer a{

    color:#ff4444;

    text-decoration:none;

    transition:.3s;

}

.site-footer a:hover{

    color:#ff7777;

}


.dashboard h2{

    font-size:34px;

    margin-bottom:35px;

    letter-spacing:1px;

}


    </style>
</head>

<body>

    <h1>Painel Administrativo</h1>

    <div class="img-edit">
        <img src="../assets/image_logo2.jpeg" alt="logo comunhão">
    </div>

    <h1>Olá <?php echo htmlspecialchars($_SESSION['nome']); ?>!</h1>
    <?php $cargos = [1 => 'Administrador Pleno', 2 => 'Operador', 3 => 'Administrador Master']; ?>
    <p style="text-align:center; color:#bbb; margin-top:-10px;">Cargo: <?= htmlspecialchars($cargos[perfilAtual()] ?? 'Desconhecido') ?></p>

    <div class="top-bar">
        <div class="search-bar">
            <input type="text" id="searchInput" placeholder="Pesquisar...">
        </div>
    </div>

    <div class="action-buttons">
        <a href="../actions/cadastroMembros.php" target="_blank"><button class="create-btn">Criar Cadastro</button></a>
        <?php if (podeGerenciar()): ?>
            <a href="../actions/criarLogin.php" target="_blank"><button class="create-btn">Criar Login</button></a>
        <?php endif; ?>
        <a href="../admin/listagemLogin.php" target="_blank"><button class="create-btn">Listar Login</button></a>
        <a href="../admin/listagemConvertidos.php" class="create-btn">Tabela dos Convertidos</a>
        <?php if (podeGerenciar()): ?>
            <button class="create-btn" onclick="gerarPDF()">Criar PDF</button>
        <?php endif; ?>
        <a href="sair.php"><button class="btn-sair">Sair</button></a>
    </div>

    <div class="table-container">
        <table id="tabelaMembros" class="table table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>CPF</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>

<!-- ===========================
     DASHBOARD
=========================== -->

<div class="dashboard">

    <h2>Estatísticas da Igreja</h2>

    <div class="graficos-grid">

        <!-- AVANÇAI -->
        <div class="grafico-card">

            <canvas id="graficoAvancai"></canvas>

            <div class="legenda-avancai">

                <div class="linha-legenda">
                    <span>
                        <span class="bolinha verde"></span>
                        Sim
                    </span>

                    <strong id="totalSimAvancai">0 membros</strong>
                </div>

                <div class="linha-legenda">
                    <span>
                        <span class="bolinha vermelha"></span>
                        Não
                    </span>

                    <strong id="totalNaoAvancai">0 membros</strong>
                </div>

            </div>

        </div>

        <!-- GABINETE -->
        <div class="grafico-card">

            <canvas id="graficoGabinete"></canvas>

            <div class="legenda-avancai">

                <div class="linha-legenda">
                    <span>
                        <span class="bolinha verde"></span>
                        Sim
                    </span>

                    <strong id="totalSimGabinete">0 membros</strong>
                </div>

                <div class="linha-legenda">
                    <span>
                        <span class="bolinha vermelha"></span>
                        Não
                    </span>

                    <strong id="totalNaoGabinete">0 membros</strong>
                </div>

            </div>

        </div>

        <!-- TOTAL DE MEMBROS -->
        <div class="grafico-card">

            <canvas id="graficoTotalMembros"></canvas>

            <div class="legenda-avancai">

                <div class="linha-legenda">

                    <span>
                        <span class="bolinha verde"></span>
                        Total
                    </span>

                    <strong id="totalMembros">0 membros</strong>

                </div>

            </div>

        </div>

    </div>

</div>

    <div class="modal fade" id="modalEditar" tabindex="-1" role="dialog" aria-labelledby="modalEditarLabel">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:#fff;">&times;</span></button>
                <h4 class="modal-title" id="modalEditarLabel" style="color: #ff4444;">Editar Membro</h4>
            </div>
            <form id="form-membros" onsubmit="event.preventDefault(); editarDadosUsuario();">
                <input type="hidden" id="editId" name="id">

                <div class="modal-body">
                    <div class="form-group">
                        <label for="editNome">Nome</label>
                        <input type="text" class="form-control" id="editNome" name="nome" required>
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
                        <label for="editDataNascimento">Data de Nascimento</label>
                        <input type="text" class="form-control" id="editDataNascimento" name="data_nascimento" placeholder="DD/MM/AAAA">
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
                    <div class="form-group">
                        <label for="editEmail">Email:</label>
                        <input type="email" name="email" class="form-control" id="editEmail" required>
                    </div>

                    <div class="form-row mt-2">
                        <div class="col-md-4">
                            <label for="editNumero">Número:</label>
                            <input type="text" name="numero" class="form-control" id="editNumero" required>
                        </div>
                        <div class="col-md-8">
                            <label for="editComplemento">Complemento:</label>
                            <input type="text" name="complemento" class="form-control" id="editComplemento" required>
                        </div>
                    </div>

                    <hr>

                    <div class="row">

                        <div class="col-md-6">
                            <label for="editEstadoCivil">Estado Civil:</label>
                            <select name="estado_civil" class="form-control" id="editEstadoCivil">
                                <option value="casado">Casado(a)</option>
                                <option value="solteiro">Solteiro(a)</option>
                                <option value="viuvo">Viúvo(a)</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label for="editTemFilhos">Tem filhos?</label>
                            <select name="tem_filhos" class="form-control" id="editTemFilhos">
                                <option value="sim">Sim</option>
                                <option value="nao">Não</option>
                            </select>
                        </div>

                        <div class="col-md-12" id="divQuantos" style="display:none; margin-top:15px;">
                            <label for="editquantos">Quantos:</label>
                            <input type="text" name="quantos" class="form-control" id="editquantos">
                        </div>

                        <div class="col-md-6">
                            <label for="editAvancai">Já fez o Avançai?</label>
                            <select name="avancai" class="form-control" id="editAvancai" required>
                                <option value="sim">Sim</option>
                                <option value="nao">Não</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label for="editGabinete">Gabinete?</label>
                            <select name="gabinete" class="form-control" id="editGabinete">
                                <option value="sim">Sim</option>
                                <option value="nao">Não</option>
                            </select>
                        </div>

                        <div class="col-md-12">
                            <label for="editcelula">Qual celula?</label>
                            <select name="celula" class="form-control" id="editcelula" required>
                                <option value="">Carregando...</option>
                        </select>
                        </div>
                    
                    </div>

                </div> <!-- FECHA O MODAL-BODY -->

                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">
                        Cancelar
                    </button>

                    <button type="button" class="btn btn-danger" onclick="editarDadosUsuario()">
                        Salvar Alterações
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>

            

    <div class="modal fade" id="modalConfirmacao" tabindex="-1" role="dialog" aria-labelledby="modalConfirmacaoLabel">
        <div class="modal-dialog modal-sm" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:#fff;">&times;</span></button>
                    <h4 class="modal-title" id="modalConfirmacaoLabel" style="color: #ff4444;">Confirmar Exclusão</h4>
                </div>
                <div class="modal-body">
                    <p>Tem certeza de que deseja excluir este membro? Esta ação não poderá ser desfeita.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Não</button>
                    <button type="button" class="btn btn-danger" onclick="deletar()">Sim, excluir</button>
                </div>
            </div>
        </div>
    </div>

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

<!-- ERRO -->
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

<!-- CAMPOS OBRIGATÓRIOS -->
<div class="modal fade" id="minhaModal3" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content custom-modal3">
      <div class="modal-header">
        <h5 class="modal-title">Campos obrigatórios</h5>
        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
      </div>
      <div class="modal-body">
        Preencha CPF, Nome e Telefone.
      </div>
      <div class="modal-footer">
        <button class="btn-fechar3" data-dismiss="modal">Fechar</button>
      </div>
    </div>
  </div>
</div>


    
    <div id="loading" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.7); z-index:9999; justify-content:center; align-items:center;">
        <h3 style="color:#ff4444;">Processando...</h3>
    </div>

    <footer class="site-footer">

    <strong>Comunhão Rara</strong><br>

    © 2025 - Todos os direitos reservados.

    <small>

        Desenvolvido por

        <a href="https://github.com/RosanoTech" target="_blank">

            Gustavo Rosano

        </a>

    </small>

</footer>
    
    <script>const PODE_GERENCIAR = <?= podeGerenciar() ? 'true' : 'false' ?>;</script>
    <script src="../js/adm.js"></script>
</body>

</html>