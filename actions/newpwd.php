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
    
    <div class="action-buttons">
        <a  href="cadastroMembros.php" target="_blank"><button class="create-btn">Criar Cadastro</button></a>
    </div>


    <form id="form-senha">
    <div class="form-section">
      <h2>Informações Pessoais</h2>

      <label for="cpf">Login:</label>
      <input type="text" id="login" name="login" class="login" required="required"/>

      <label for="nome">Senha Atual:</label>
      <input type="text" id="senha_atual" name="senha_atual" class="senha_atual" required="required"/>

      <label for="data_nascimento">Senha nova</label>
      <input type="text" lang="pt-BR" id="senha_nova" name="senha_nova" class="senha_nova" required="required">

      <label for="genero">Confirme nova senha:</label>
      <input type="text" id="confirmar_senha" name="confirmar_senha" class="confirmar_senha" required="required" >

      <button type="submit" class="botao-gradiente" onclick="salvar()">
        Enviar Cadastro
      </button>
    </div>
  </form>

  <footer
    class="site-footer fade-in"
    style="
      background-color: #111;
      color: #fff;
      padding: 30px 15px;
      text-align: center;
      margin-top: 50px;
      border-top: 2px solid #ff4444;
    "
  >
    <p style="margin: 0; font-size: 16px;">
      © 2025 <strong style="color: #ff4444;">Comunhão Rara</strong> — Todos os direitos
      reservados.
    </p>
    <p style="margin-top: 8px; font-size: 14px;">
      Desenvolvido por
      <a
        href="https://github.com/RosanoTech"
        target="_blank"
        style="color: #ff4444; font-weight: bold; text-decoration: none;"
        >Gustavo Rosano</a
      >
    </p>
  </footer>
  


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
        </div>
        <div class="modal-footer">
          <button type="button" class="btn-fechar3" data-dismiss="modal">Fechar</button>
        </div>
      </div>
    </div>
  </div>
  
  
<script src="js/newpdw.js"></script>
</body>
</html>