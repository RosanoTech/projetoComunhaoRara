<?php
  header("Access-Control-Allow-Origin", "*");
  header("Access-Control-Allow-Methods",'GET,PUT,POST,DELETE')
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <link rel="icon" type="image/jpeg" href="assets/image_logo2.jpeg">
  <link rel="stylesheet" href="css/cadastromembros.css">
   <!-- CSS primeiro -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css" />
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    
    <!-- Scripts na ordem correta: jQuery primeiro, depois as dependências -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>


  <title>Login-Adminstrador</title>
  <style>
    /* colocar em um arquivo style.css*/
    * {
      box-sizing: border-box; 
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    body {
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
      background: linear-gradient(135deg, #000000, #1a1a1a);
    }

    .wrapper {
      position: relative;
      display: flex;
      flex-direction: column;
      align-items: center;
    }

    .logo-cima {
      width: 120px;
      margin-bottom: -40px;
      z-index: 2;
    }

    .login-container {
      background-color: #1c1c1c;
      padding: 2rem;
      border-radius: 1rem;
      box-shadow: 0 0 25px rgba(255, 0, 0, 0.3);
      width: 100%;
      max-width: 400px;
      border: 1px solid #ff0000;
      z-index: 1;
      position: relative;
    }

    .login-container h2 {
      text-align: center;
      margin-bottom: 1.5rem;
      color: #ff4d4d;
    }

    .form-group {
      margin-bottom: 1rem;
    }

    .form-group label {
      display: block;
      margin-bottom: 0.5rem;
      color: #ddd;
    }

    .form-group input {
      width: 100%;
      padding: 0.75rem;
      background-color: #2a2a2a;
      color: #fff;
      border: 1px solid #ff4d4d;
      border-radius: 0.5rem;
      font-size: 1rem;
    }

    .form-group input::placeholder {
      color: #bbb;
    }

    .login-btn {
      width: 100%;
      padding: 0.75rem;
      background-color: #ff0000;
      border: none;
      color: white;
      font-size: 1rem;
      border-radius: 0.5rem;
      cursor: pointer;
      transition: background 0.3s ease;
    }

    .login-btn:hover {
      background-color: #ff0000;
    }

    h1{
        color:red ;
    /* Seletor(uma tag html)*/    
        
    }
    </style>
</head>
<body>
    
        <div class="wrapper">
          <h1 style="color: red; text-align: center;">Comunhão Rara</h1>
      
          <img src="assets/image_logo2.jpeg" class="logo-cima" alt="Logo" />
      
          <div class="login-container">
            <h2>Login</h2>
            <form id="form-login" method="POST">
              <div class="form-group">
                <label for="username">Email:</label>
                <input type="text" id="username" name="username" placeholder="Digite seu usuário" required />
              </div>
              <div class="form-group">
                <label for="password">Senha:</label>
                <input type="password" id="password" name="password" placeholder="Digite sua senha" required />
              </div>
              <button type="button" class="login-btn" onclick="login()">Entrar</button>
            </form>
            <div id="mensagem" class="alert text-center" role="alert">
            <!--<h5>Oi</h5>-->    
            </div>
          </div>
        </div>


<!-- Modal personalizada 1 -->
  <div class="modal fade custom-modal" id="minhaModal" tabindex="-1" role="dialog" aria-labelledby="modalTitulo" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content custom-modal">
        <div class="modal-header">
          <h5 class="modal-title" id="modalTitulo">Cadastro enviado!</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Fechar">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          Login feito com sucesso!
        </div>
        <div class="modal-footer">
          <button type="button" class="btn-fechar" data-dismiss="modal">Fechar</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal personalizada 2 -->
  <div class="modal fade  custom-modal2" id="minhaModal2" tabindex="-1" role="dialog" aria-labelledby="modalTitulo2" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content custom-modal2">
        <div class="modal-header">
          <h5 class="modal-title" id="modalTitulo2">Erro!</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Fechar">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          Erro no login!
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
          <strong>Email e senha.</strong>.
        </div>
        <div class="modal-footer">
          <button type="button" class="btn-fechar3" data-dismiss="modal">Fechar</button>
        </div>
      </div>
    </div>
  </div>
  

        


<script>
  console.log("oi");
</script>      
<script src="js/login.js"></script>



  <!--Colocar em formato de email o campo email-->
  <!--Criar um link "Esqueceu sua senha?" que envia o email cadastrado para uma nova senha-->
  <!--"Problemas com seu email?" colocar o email alternativo para enviar a senha-->
</body>
</html>