<?php

header('Access-Control-Allow-Origin: *');
header("Access-Control-Allow-Methods", 'GET,PUT,POST,DELETE');
header('Character-Encoding: utf-8');
header('Content-Type: text/html; charset=utf-8');
ini_set('display_errors', 0 );
error_reporting(0);
session_start();
 
  if ( empty($_SESSION['id']) && empty($_SESSION['nome']) ){
   
    header("Location: login.php");        
   
    echo $_SESSION['id'];
    echo $_SESSION['nome'];

    $nome = $_SESSION['nome'];

}

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Painel Admin - Cadastro de Membros</title>
    <link rel="icon" type="image/jpeg" href="assets/image_logo2.jpeg" />
     <!-- CSS primeiro -->
     <link rel="stylesheet" href="css/cadastromembros.css"> 
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css" />
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    
    <!-- Scripts na ordem correta: jQuery primeiro, depois as dependências -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

    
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
            height: auto;
            display: block;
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
            padding: 12px 14px;
            border: 1px solid #444;
            border-radius: 6px;
            background: #1f1f1f;
            color: #fff;
            margin-bottom: 14px;
        }

        .search-bar input:focus {
            border-color: #ff4444;
            outline: none;
        }

        .action-buttons {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 20px;
        }

        .action-buttons button {
            padding: 10px 18px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 15px;
            font-weight: 500;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.4);
        }

        .edit-btn {
            background-color: #6c757d;
            color: white;
        }

        .edit-btn:hover {
            background-color: #5a6268;
            transform: translateY(-1px);
        }

        .delete-btn {
            background-color: #ff4444;
            color: white;
        }

        .delete-btn:hover {
            background-color: #d63031;
            transform: translateY(-1px);
        }

        .create-btn {
            background-color: #420a0aff;
            color: white;
        }

        .create-btn:hover {
            background-color: #5b1010;
            transform: translateY(-1px);
        }

        .table-container {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: #1b1b1b;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(255, 68, 68, 0.15);
            margin-top: 10px;
        }

        th,
        td {
            padding: 12px 10px;
            text-align: left;
            border-bottom: 1px solid #2b2b2b;
            white-space: nowrap;
        }

        th {
            background-color: #ff4444;
            color: white;
            font-weight: 600;
        }

        tr:hover {
            background-color: #2a2a2a;
        }

        .modal-content {
            background: #1e1e1e;
            color: #fff;
            border-radius: 8px;
        }

        .modal-header,
        .modal-footer {
            border: none;
        }

        .modal-header .close {
            color: #fff;
            opacity: 1;
            font-size: 30px;
            font-weight: 700;
        }

        .modal-body input,
        .modal-body select {
            margin-bottom: 12px;
            padding: 12px;
            width: 100%;
            background: #2a2a2a;
            color: #fff;
            border: 1px solid #444;
            border-radius: 6px;
        }

        @media (max-width: 768px) {
            table {
                font-size: 12px;
                min-width: 600px;
            }

            .search-bar input {
                max-width: 100%;
            }

            .action-buttons button {
                font-size: 14px;
                padding: 8px 12px;
            }
        }

        @media (max-width: 480px) {
            .action-buttons {
                flex-direction: column;
                align-items: stretch;
            }

            .action-buttons button {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <h1>Painel Administrativo</h1>

    <div class="img-edit">
        <img src="assets/image_logo2.jpeg" alt="logo comunhão">
    </div>
    <h1> Olá <?php echo $_SESSION['nome'] ?>!</h1>  
    <a  href="sair.php"><button class="create-btn">Sair</button></a>      
    <div class="top-bar">
        <div class="search-bar">
            <input type="text" id="searchInput" placeholder="Pesquisar por nome, email ou CPF...">
        </div>
    </div>

    <div class="action-buttons">
        <a  href="cadastroMembros.php" target="_blank"><button class="create-btn">Criar Cadastro</button></a>
    </div>

    <div class="table-container">
        <table id="tabelaMembros">
            <thead>
                <tr>
                    
                    <th>ID</th>
                    <th>Nome</th>
                    <!--<th>Data Nasc.</th>-->
                    <th>CPF</th>
                    <!--<th>Gênero</th>
                    <th>CEP</th>
                    <th>Rua</th>
                    <th>Bairro</th>
                    <th>Cidade</th>
                    <th>Estado</th>
                    <th>Número</th>
                    <th>Complemento</th>
                    <th>Estado Civil</th>
                    <th>Filhos?</th>
                    <th>Quantos</th>
                    <th>Avancai</th>
                    <th>Gabinete</th>
                    <th>Telefone</th>
                    <th>Email</th>-->
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>

  <!-- Modal Editar -->
<div id="modalEditar" class="modal fade" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Editar Membro</h4>
            </div>

            <!-- FORM ABERTO AQUI -->
            <form id="form-membros" method="POST" action="">
                <div class="modal-body">
                    <input type="hidden" id="editId" name="id">

                    <input type="text" id="editNome" name="nome" placeholder="Nome" class="nome form-control">
                    <input type="date" id="editDataNascimento" name="data_nascimento" placeholder="Data de Nascimento" class="data_nascimento form-control">
                    <input type="text" id="editCPF" name="cpf" placeholder="CPF" class="cpf form-control">
                    <input type="text" id="editGenero" name="genero" placeholder="Gênero" class="genero form-control">
                    <input type="text" id="editCEP" name="cep" placeholder="CEP" class="cep form-control">
                    <input type="text" id="editRua" name="rua" placeholder="Rua" class="rua form-control">
                    <input type="text" id="editNumero" name="numero" placeholder="Número" class="numero form-control">
                    <input type="text" id="editComplemento" name="complemento" placeholder="Complemento" class="complemento form-control">
                    <input type="text" id="editBairro" name="bairro" placeholder="Bairro" class="bairro form-control">
                    <input type="text" id="editCidade" name="cidade" placeholder="Cidade" class="cidade form-control">
                    <input type="text" id="editEstado" name="estado" placeholder="Estado" class="estado form-control">
                    <input type="text" id="editEstadoCivil" name="estado_civil" placeholder="Estado Civil" class="estado_civil form-control">
                    <input type="text" id="editFilhos" name="tem_filhos" placeholder="Tem filhos?" class="tem_filhos form-control">
                    <input type="text" id="editQuantos" name="quantos" placeholder="Quantos" class="quantos form-control">
                    <input type="text" id="editAvancai" name="avancai" placeholder="Avancai" class="avancai form-control">
                    <input type="text" id="editGabinete" name="gabinete" placeholder="Gabinete" class="gabinete form-control">
                    <input type="text" id="editTelefone" name="telefone" placeholder="Telefone" class="numero_telefone form-control">
                    <input type="email" id="editEmail" name="email" placeholder="Email" class="email form-control">
                </div>

                <div class="modal-footer">
                    <button type="button" class="create-btn" onclick="editarDadosUsuario()">Salvar</button>
                    <button type="button" class="delete-btn" data-dismiss="modal">Cancelar</button>
                </div>
            </form>
            <!-- FORM FECHADO AQUI -->

        </div>
    </div>
</div>

<!-- Modal Confirmação -->
<div id="modalConfirmacao3" class="modal fade" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-body">
                <p id="textoConfirmacao">Está ação não pode ser desfeita, Deseja realmente excluir?</p>
                <button id="btnConfirmarAcao" class="create-btn">Confirmar</button>
                <button class="delete-btn" data-dismiss="modal">Cancelar</button>
            </div>
        </div>
    </div>
</div>


    <!-- Modal Confirmação -->
    <div id="modalConfirmacao" class="modal fade" role="dialog">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-body">
                    <p id="textoConfirmacao">Está ação não pode ser desfeita, Deseja realmente excluir?</p>
                    <button id="btnConfirmarAcao" class="create-btn" onclick="deletar();">Confirmar</button>
                    <button class="delete-btn" data-dismiss="modal">Cancelar</button>
                </div>
            </div>
        </div>
    </div>



<!-- Modal personalizada 1 -->
  <div class="modal fade" id="minhaModal" tabindex="-1" role="dialog" aria-labelledby="modalTitulo" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content custom-modal">
        <div class="modal-header">
          <h5 class="modal-title" id="modalTitulo">Sucesso ao editar!</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Fechar">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          Sucesso ao editar o membro!
        </div>
        <div class="modal-footer">
          <button type="button" class="btn-fechar" data-dismiss="modal">Fechar</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal personalizada 2 -->
  <div class="modal fade" id="minhaModal2" tabindex="-1" role="dialog" aria-labelledby="modalTitulo2" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content custom-modal2">
        <div class="modal-header">
          <h5 class="modal-title" id="modalTitulo2">Erro!</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Fechar">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          Ocorreu algum erro ao editar.
        </div>
        <div class="modal-footer">
          <button type="button" class="btn-fechar2" data-dismiss="modal">Fechar</button>
        </div>
      </div>
    </div>
  </div>



   <!-- Modal personalizada 3 -->
  <div class="modal fade" id="minhaModal3" tabindex="-1" role="dialog" aria-labelledby="modalTitulo3" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content custom-modal3">
        <div class="modal-header">
          <h5 class="modal-title" id="modalTitulo3">Campos obrigatórios faltando</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Fechar">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          Por favor, preencha todos os campos obrigatórios: <br>
          <strong>CPF, Nome e Telefone</strong>.
        </div>
        <div class="modal-footer">
          <button type="button" class="btn-fechar3" data-dismiss="modal">Fechar</button>
        </div>
      </div>
    </div>
  </div>

  
  
  
<script src="js/adm.js"></script>
</body>
</html>