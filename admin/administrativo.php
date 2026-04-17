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

    <!-- CSS -->
    <link rel="stylesheet" href="../css/cadastromembros.css">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css" />
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">

    <!-- JS -->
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
        }

        .create-btn {
            background-color: #420a0a;
            color: white;
            padding: 10px 18px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        table {
            width: 100%;
            background: #1b1b1b;
        }

        th {
            background-color: #ff4444;
            color: white;
        }
    </style>
</head>

<body>

    <h1>Painel Administrativo</h1>

    <div class="img-edit">
        <img src="../assets/image_logo2.jpeg" alt="logo comunhão">
    </div>

    <h1>Olá <?php echo $_SESSION['nome']; ?>!</h1>

    <a href="sair.php">
        <button class="create-btn">Sair</button>
    </a>

    <div class="top-bar">
        <div class="search-bar">
            <input type="text" id="searchInput" placeholder="Pesquisar...">
        </div>
    </div>

    <div class="action-buttons">
        <a href="../actions/cadastroMembros.php" target="_blank">
            <button class="create-btn">Criar Cadastro</button>
        </a>
    </div>

    <div class="table-container">
        <table id="tabelaMembros">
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

    
    <footer class="site-footer fade-in">
        © 2025 Comunhão Rara - Todos os direitos reservados.<br>
        <small style="color: #ff4444;">
            Desenvolvido por <a href="https://github.com/RosanoTech" target="_blank" style="color: #ff7777; text-decoration: none;">Gustavo Rosano</a>
        </small>
    </footer>
    
    
<script src="../js/adm.js"></script>
</body>

</html>