<?php

header('Access-Control-Allow-Origin: *');
header("Access-Control-Allow-Methods", 'GET,PUT,POST,DELETE');
header('Character-Encoding: utf-8');
header('Content-Type: text/html; charset=utf-8');

ini_set('display_errors', 0);
error_reporting(0);

session_start();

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
            overflow-x: hidden;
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

        .search-bar {
            width: 100%;
            display: flex;
            justify-content: center;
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

        .btn-voltar {
            background-color: #2b2b2b;
            color: white;
            padding: 10px 18px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            transition: background 0.3s;
            text-decoration: none;
            display: inline-block;
        }

        .btn-voltar:hover {
            background-color: #3a3a3a;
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
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        table#tabelaLogin {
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

        table#tabelaLogin tbody tr.odd,
        table#tabelaLogin tbody tr.even,
        table#tabelaLogin tbody tr {
            background-color: #1b1b1b !important;
            background: #1b1b1b !important;
            color: #eee !important;
            border-bottom: 1px solid #2b2b2b !important;
        }

        table#tabelaLogin tbody tr td {
            color: #eee !important;
            padding: 12px 10px !important;
            vertical-align: middle !important;
        }

        table#tabelaLogin tbody tr:hover,
        table#tabelaLogin tbody tr.odd:hover,
        table#tabelaLogin tbody tr.even:hover {
            background-color: #252525 !important;
            background: #252525 !important;
        }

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

        .dataTables_wrapper .dataTables_filter {
            display: none !important;
        }

        /* ======================================================== */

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
        .modal-body input {
            background-color: #2b2b2b;
            color: #fff;
            border: 1px solid #555;
        }
        .modal-body input:focus {
            background-color: #333;
            color: #fff;
        }
        .modal-body label {
            color: #ccc;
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
    margin-bottom: 35px;
    font-size: 34px;
    font-weight: bold;
    letter-spacing: 1px;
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

    flex-wrap: wrap;

    gap: 6px;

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

/* =====================================
   FOOTER
===================================== */
.site-footer {
    margin: 70px -20px -20px -20px;
    padding: 40px 20px 30px;
    text-align: center;
    border-top: 1px solid #333;
    background: linear-gradient(180deg, #181818 0%, #111 100%);
    color: #9d9d9d;
    position: relative;
}

.site-footer::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 3px;
    background: linear-gradient(90deg, transparent, #ff4444, transparent);
}

.site-footer strong {
    display: block;
    color: #ff4444;
    font-size: 20px;
    letter-spacing: 1px;
    margin-bottom: 6px;
}

.site-footer small {
    display: block;
    margin-top: 10px;
    font-size: 13px;
    color: #7a7a7a;
}

.site-footer a {
    color: #ff4444;
    text-decoration: none;
    font-weight: 600;
    transition: color .3s, text-shadow .3s;
}

.site-footer a:hover {
    color: #ff7777;
    text-shadow: 0 0 8px rgba(255, 68, 68, 0.6);
}

/* =====================================
   RESPONSIVIDADE GERAL
===================================== */
@media (max-width: 768px) {
    body {
        padding: 12px;
    }

    h1 {
        font-size: 22px;
        margin-bottom: 18px;
    }

    .img-edit {
        width: 90px;
        margin-bottom: 15px;
    }

    .action-buttons {
        gap: 8px;
    }

    .create-btn,
    .btn-voltar,
    .btn-sair {
        padding: 9px 14px;
        font-size: 14px;
    }

    .table-container {
        padding: 6px;
    }

    table#tabelaLogin th,
    table#tabelaLogin td {
        padding: 8px 6px !important;
        font-size: 13px;
    }

    .graficos-grid {
        grid-template-columns: 1fr;
        gap: 20px;
    }

    .grafico-card canvas {
        height: 200px !important;
    }

    .dashboard h2 {
        font-size: 24px;
        margin-bottom: 20px;
    }

    .linha-legenda {
        font-size: 14px;
    }

    .modal-dialog {
        margin: 10px;
    }

    .modal-body input,
    .modal-body select {
        width: 100%;
    }

    .site-footer {
        margin: 50px -12px -12px -12px;
        padding: 28px 12px 22px;
    }

    .site-footer strong {
        font-size: 17px;
    }
}

@media (max-width: 480px) {
    h1 {
        font-size: 19px;
    }

    .search-bar input {
        padding: 10px;
        font-size: 14px;
    }

    table#tabelaLogin th,
    table#tabelaLogin td {
        font-size: 12px;
        padding: 6px 4px !important;
    }

    .dashboard h2 {
        font-size: 20px;
    }

    .grafico-card {
        padding: 14px;
    }

    .grafico-card canvas {
        height: 180px !important;
    }

    .site-footer strong {
        font-size: 16px;
    }
}
    </style>
</head>

<body>

    <h1>Painel Administrativo</h1>

    <div class="img-edit">
        <img src="../assets/image_logo2.jpeg" alt="logo comunhão">
    </div>

    <h1>Olá <?php echo htmlspecialchars($_SESSION['nome']); ?>!</h1>

    <div class="top-bar">
        <div class="search-bar">
            <input type="text" id="searchInput" placeholder="Pesquisar...">
        </div>
    </div>

    <div class="action-buttons">
        <a href="../admin/administrativo.php" class="btn-voltar">Voltar</a>
        <a href="sair.php"><button class="btn-sair">Sair</button></a>
    </div>

    <div class="table-container">
        <table id="tabelaLogin" class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>CPF</th>
                    <th>Perfil</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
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
                    <label>CPF:</label>
                    <input type="text" id="cpf" name="cpf" required/>
                    </div>
                    <div class="form-group">
                    <label>Senha:</label>
                    <input type="password" id="senha" name="senha" required/>
                    </div>
                    <div class="form-group">
                    <label for="perfil">Perfil:</label>
                    <select style="color: black; width: 100%;" id="perfil" name="perfil" required>
                        <option value="">Carregando...</option>
                    </select>
                </div>
                    <hr>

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
        <strong>Comunhão Rara</strong>
        © <?php echo date('Y'); ?> - Todos os direitos reservados.
        <small>
            Desenvolvido por
            <a href="https://github.com/RosanoTech" target="_blank" rel="noopener">Gustavo Rosano</a>
        </small>
    </footer>

    <script src="../js/listarLogin.js"></script>
</body>
</html>