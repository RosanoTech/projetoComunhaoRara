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
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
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
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Inter', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(145deg, #0a0a0a 0%, #1a1a1a 50%, #0d0d0d 100%);
            color: #eee;
            min-height: 100vh;
            padding: 20px;
            position: relative;
        }

        /* Efeito de overlay sutil */
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: radial-gradient(circle at 50% 0%, rgba(255, 68, 68, 0.03) 0%, transparent 70%);
            pointer-events: none;
            z-index: 0;
        }

        .container-principal {
            max-width: 1200px;
            margin: 0 auto;
            position: relative;
            z-index: 1;
        }

        /* Header / Topo */
        .header-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 30px;
            padding: 20px 30px;
            background: rgba(20, 20, 20, 0.7);
            backdrop-filter: blur(10px);
            border-radius: 16px;
            border: 1px solid rgba(255, 68, 68, 0.15);
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.5);
        }

        .header-left {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .logo-mini {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            overflow: hidden;
            border: 2px solid #ff4444;
            box-shadow: 0 0 20px rgba(255, 68, 68, 0.2);
        }

        .logo-mini img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .header-title h1 {
            font-size: 24px;
            color: #fff;
            margin: 0;
            font-weight: 700;
            background: linear-gradient(135deg, #ff4444, #ff6b6b);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            text-shadow: none;
        }

        .header-title span {
            font-size: 14px;
            color: #888;
            -webkit-text-fill-color: #888;
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 10px;
            background: rgba(255, 255, 255, 0.05);
            padding: 8px 16px 8px 12px;
            border-radius: 50px;
            border: 1px solid rgba(255, 255, 255, 0.08);
        }

        .user-info i {
            color: #ff4444;
            font-size: 18px;
        }

        .user-info span {
            font-weight: 500;
            color: #fff;
        }

        .btn-sair {
            background: transparent;
            border: 1px solid rgba(255, 68, 68, 0.3);
            color: #ff4444;
            padding: 8px 20px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.3s ease;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .btn-sair:hover {
            background: #ff4444;
            color: #fff;
            border-color: #ff4444;
            box-shadow: 0 0 25px rgba(255, 68, 68, 0.3);
            transform: translateY(-2px);
        }

        /* Cards de estatísticas */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: rgba(20, 20, 20, 0.7);
            backdrop-filter: blur(10px);
            border-radius: 16px;
            padding: 20px 25px;
            border: 1px solid rgba(255, 255, 255, 0.05);
            display: flex;
            align-items: center;
            gap: 15px;
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            border-color: rgba(255, 68, 68, 0.2);
            box-shadow: 0 8px 30px rgba(255, 68, 68, 0.1);
        }

        .stat-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
        }

        .stat-icon.red {
            background: rgba(255, 68, 68, 0.15);
            color: #ff4444;
        }

        .stat-icon.blue {
            background: rgba(68, 130, 255, 0.15);
            color: #4482ff;
        }

        .stat-icon.green {
            background: rgba(68, 255, 130, 0.15);
            color: #44ff82;
        }

        .stat-info h3 {
            font-size: 22px;
            font-weight: 700;
            color: #fff;
            margin: 0;
        }

        .stat-info p {
            font-size: 13px;
            color: #888;
            margin: 0;
        }

        /* Barra de Ações */
        .actions-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 25px;
            background: rgba(20, 20, 20, 0.5);
            backdrop-filter: blur(10px);
            padding: 15px 25px;
            border-radius: 16px;
            border: 1px solid rgba(255, 255, 255, 0.05);
        }

        .actions-left {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .btn-action {
            padding: 10px 22px;
            border: none;
            border-radius: 50px;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.3s ease;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
        }

        .btn-action i {
            font-size: 16px;
        }

        .btn-primary-custom {
            background: linear-gradient(135deg, #ff4444, #cc0000);
            color: white;
            box-shadow: 0 4px 15px rgba(255, 68, 68, 0.2);
        }

        .btn-primary-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(255, 68, 68, 0.4);
            color: white;
            text-decoration: none;
        }

        .btn-secondary-custom {
            background: rgba(255, 255, 255, 0.08);
            color: #ccc;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .btn-secondary-custom:hover {
            background: rgba(255, 255, 255, 0.15);
            color: #fff;
            text-decoration: none;
        }

        .btn-success-custom {
            background: linear-gradient(135deg, #00c853, #009624);
            color: white;
            box-shadow: 0 4px 15px rgba(0, 200, 83, 0.2);
        }

        .btn-success-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0, 200, 83, 0.4);
            color: white;
            text-decoration: none;
        }

        /* Formulário estilizado */
        .form-section {
            max-width: 700px;
            margin: 0 auto 40px;
            background: rgba(20, 20, 20, 0.8);
            backdrop-filter: blur(10px);
            padding: 40px 45px;
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.05);
            box-shadow: 0 8px 40px rgba(0, 0, 0, 0.5);
            transition: all 0.3s ease;
        }

        .form-section:hover {
            border-color: rgba(255, 68, 68, 0.2);
        }

        .form-section h2 {
            font-size: 26px;
            font-weight: 700;
            margin-bottom: 30px;
            text-align: center;
            background: linear-gradient(135deg, #ff4444, #ff6b6b);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
        }

        .form-section h2 i {
            -webkit-text-fill-color: #ff4444;
        }

        .form-group-custom {
            margin-bottom: 20px;
        }

        .form-group-custom label {
            display: block;
            font-weight: 500;
            font-size: 14px;
            color: #aaa;
            margin-bottom: 6px;
            letter-spacing: 0.3px;
        }

        .form-group-custom label i {
            margin-right: 8px;
            color: #ff4444;
        }

        .form-group-custom input,
        .form-group-custom select {
            width: 100%;
            padding: 14px 16px;
            background: rgba(255, 255, 255, 0.05);
            color: #fff;
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 12px;
            font-size: 15px;
            transition: all 0.3s ease;
            font-family: 'Inter', sans-serif;
        }

        .form-group-custom input:focus,
        .form-group-custom select:focus {
            outline: none;
            border-color: #ff4444;
            box-shadow: 0 0 0 4px rgba(255, 68, 68, 0.1);
            background: rgba(255, 255, 255, 0.08);
        }

        .form-group-custom input::placeholder {
            color: #555;
        }

        .form-group-custom input:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        .btn-submit {
            width: 100%;
            padding: 16px;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 700;
            color: white;
            background: linear-gradient(135deg, #ff4444, #cc0000);
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            letter-spacing: 0.5px;
        }

        .btn-submit:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 30px rgba(255, 68, 68, 0.4);
        }

        .btn-submit:active {
            transform: translateY(0px);
        }

        /* Modais estilizadas */
        .custom-modal {
            background: linear-gradient(145deg, #1a1a1a, #0d0d0d);
            border-radius: 20px;
            border: 1px solid rgba(255, 68, 68, 0.2);
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.8);
            color: #fff;
        }

        .custom-modal .modal-header {
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
            padding: 20px 25px;
        }

        .custom-modal .modal-header .modal-title {
            font-weight: 700;
            font-size: 20px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .custom-modal .modal-body {
            padding: 25px;
            color: #ccc;
            font-size: 15px;
            line-height: 1.6;
        }

        .custom-modal .modal-footer {
            border-top: 1px solid rgba(255, 255, 255, 0.05);
            padding: 15px 25px;
        }

        .btn-fechar,
        .btn-fechar2,
        .btn-fechar3 {
            padding: 10px 30px;
            border: none;
            border-radius: 50px;
            font-weight: 600;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.3s ease;
            background: linear-gradient(135deg, #ff4444, #cc0000);
            color: white;
        }

        .btn-fechar:hover,
        .btn-fechar2:hover,
        .btn-fechar3:hover {
            transform: scale(1.05);
            box-shadow: 0 4px 20px rgba(255, 68, 68, 0.3);
        }

        .modal-success .modal-title {
            color: #44ff82;
        }

        .modal-error .modal-title {
            color: #ff4444;
        }

        .modal-warning .modal-title {
            color: #ffbb44;
        }

        /* Footer */
        .site-footer {
            background: rgba(10, 10, 10, 0.8);
            backdrop-filter: blur(10px);
            color: #fff;
            padding: 30px 15px;
            text-align: center;
            margin-top: 50px;
            border-top: 1px solid rgba(255, 68, 68, 0.15);
            border-radius: 16px;
        }

        .site-footer p {
            margin: 0;
            font-size: 15px;
            color: #888;
        }

        .site-footer strong {
            color: #ff4444;
        }

        .site-footer a {
            color: #ff4444;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .site-footer a:hover {
            color: #ff6b6b;
            text-decoration: underline;
        }

        .footer-social {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-top: 15px;
        }

        .footer-social a {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.05);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #888;
            transition: all 0.3s ease;
            font-size: 18px;
            text-decoration: none;
        }

        .footer-social a:hover {
            background: rgba(255, 68, 68, 0.15);
            color: #ff4444;
            transform: translateY(-3px);
            text-decoration: none;
        }

        /* Responsividade */
        @media (max-width: 768px) {
            .header-top {
                flex-direction: column;
                align-items: stretch;
                padding: 15px 20px;
            }

            .header-left {
                flex-direction: column;
                text-align: center;
            }

            .header-right {
                justify-content: center;
            }

            .actions-bar {
                flex-direction: column;
                align-items: stretch;
            }

            .actions-left {
                justify-content: center;
            }

            .form-section {
                padding: 25px 20px;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .stat-card {
                padding: 15px 20px;
            }
        }

        @media (max-width: 480px) {
            .header-title h1 {
                font-size: 20px;
            }

            .btn-action {
                width: 100%;
                justify-content: center;
            }

            .form-section h2 {
                font-size: 22px;
            }
        }

        /* Animações */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .fade-in {
            animation: fadeInUp 0.6s ease forwards;
        }

        .fade-in-delay-1 {
            animation-delay: 0.1s;
            opacity: 0;
        }

        .fade-in-delay-2 {
            animation-delay: 0.2s;
            opacity: 0;
        }

        .fade-in-delay-3 {
            animation-delay: 0.3s;
            opacity: 0;
        }
    </style>
</head>
<body>
    <div class="container-principal">

        <!-- Header Superior -->
        <header class="header-top fade-in">
            <div class="header-left">
                <div class="logo-mini">
                    <img src="assets/image_logo2.jpeg" alt="logo comunhão">
                </div>
                <div class="header-title">
                    <h1>Painel Administrativo</h1>
                    <span>Comunhão Rara · Gestão de Membros</span>
                </div>
            </div>
            <div class="header-right">
                <div class="user-info">
                    <i class="fas fa-user-circle"></i>
                    <span>Olá, <?php echo $_SESSION['nome'] ?>!</span>
                </div>
                <a href="sair.php" class="btn-sair">
                    <i class="fas fa-sign-out-alt"></i> Sair
                </a>
            </div>
        </header>

        <!-- Cards de Estatísticas (exemplo) -->
        <div class="stats-grid fade-in fade-in-delay-1">
            <div class="stat-card">
                <div class="stat-icon red">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-info">
                    <h3>0</h3>
                    <p>Membros Ativos</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon blue">
                    <i class="fas fa-user-plus"></i>
                </div>
                <div class="stat-info">
                    <h3>0</h3>
                    <p>Novos Cadastros</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon green">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="stat-info">
                    <h3>0</h3>
                    <p>Verificações</p>
                </div>
            </div>
        </div>

        <!-- Barra de Ações -->
        <div class="actions-bar fade-in fade-in-delay-2">
            <div class="actions-left">
                <a href="cadastroMembros.php" target="_blank" class="btn-action btn-primary-custom">
                    <i class="fas fa-plus-circle"></i> Criar Cadastro
                </a>
                <button class="btn-action btn-secondary-custom" onclick="window.location.reload();">
                    <i class="fas fa-sync"></i> Atualizar
                </button>
            </div>
            <div>
                <span style="color: #555; font-size: 14px;">
                    <i class="fas fa-lock" style="color: #ff4444;"></i> Área segura
                </span>
            </div>
        </div>

        <!-- Formulário de Alteração de Senha -->
        <form id="form-senha" class="fade-in fade-in-delay-3">
            <div class="form-section">
                <h2>
                    <i class="fas fa-key"></i> Alterar Senha
                </h2>

                <div class="form-group-custom">
                    <label for="login">
                        <i class="fas fa-user"></i> Login
                    </label>
                    <input type="text" id="login" name="login" placeholder="Digite seu login" required="required"/>
                </div>

                <div class="form-group-custom">
                    <label for="senha_atual">
                        <i class="fas fa-lock"></i> Senha Atual
                    </label>
                    <input type="password" id="senha_atual" name="senha_atual" placeholder="Digite sua senha atual" required="required"/>
                </div>

                <div class="form-group-custom">
                    <label for="senha_nova">
                        <i class="fas fa-key"></i> Nova Senha
                    </label>
                    <input type="password" lang="pt-BR" id="senha_nova" name="senha_nova" placeholder="Digite a nova senha" required="required">
                </div>

                <div class="form-group-custom">
                    <label for="confirmar_senha">
                        <i class="fas fa-check-circle"></i> Confirmar Nova Senha
                    </label>
                    <input type="password" id="confirmar_senha" name="confirmar_senha" placeholder="Confirme a nova senha" required="required">
                </div>

                <button type="submit" class="btn-submit" onclick="salvar()">
                    <i class="fas fa-save"></i> Enviar Cadastro
                </button>
            </div>
        </form>

        <!-- Footer -->
        <footer class="site-footer fade-in">
            <p>
                © 2025 <strong>Comunhão Rara</strong> — Todos os direitos reservados.
            </p>
            <p style="margin-top: 8px; font-size: 14px;">
                Desenvolvido por
                <a href="https://github.com/RosanoTech" target="_blank">
                    <i class="fab fa-github"></i> Gustavo Rosano
                </a>
            </p>
            <div class="footer-social">
                <a href="#" target="_blank"><i class="fab fa-facebook-f"></i></a>
                <a href="#" target="_blank"><i class="fab fa-instagram"></i></a>
                <a href="#" target="_blank"><i class="fab fa-youtube"></i></a>
                <a href="#" target="_blank"><i class="fab fa-github"></i></a>
            </div>
        </footer>

    </div>

    <!-- Modal Sucesso -->
    <div class="modal fade" id="minhaModal" tabindex="-1" role="dialog" aria-labelledby="modalTitulo" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content custom-modal modal-success">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitulo">
                        <i class="fas fa-check-circle" style="color: #44ff82;"></i>
                        Sucesso ao editar!
                    </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Fechar" style="color: #fff; opacity: 0.6;">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <i class="fas fa-check-circle" style="color: #44ff82; font-size: 24px; margin-right: 10px;"></i>
                    Sucesso ao editar o membro!
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-fechar" data-dismiss="modal">
                        <i class="fas fa-check"></i> Fechar
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Erro -->
    <div class="modal fade" id="minhaModal2" tabindex="-1" role="dialog" aria-labelledby="modalTitulo2" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content custom-modal modal-error">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitulo2">
                        <i class="fas fa-exclamation-circle" style="color: #ff4444;"></i>
                        Erro!
                    </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Fechar" style="color: #fff; opacity: 0.6;">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <i class="fas fa-exclamation-triangle" style="color: #ff4444; font-size: 24px; margin-right: 10px;"></i>
                    Ocorreu algum erro ao editar.
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-fechar2" data-dismiss="modal">
                        <i class="fas fa-times"></i> Fechar
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Campos Faltando -->
    <div class="modal fade" id="minhaModal3" tabindex="-1" role="dialog" aria-labelledby="modalTitulo3" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content custom-modal modal-warning">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitulo3">
                        <i class="fas fa-exclamation-triangle" style="color: #ffbb44;"></i>
                        Campos obrigatórios faltando
                    </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Fechar" style="color: #fff; opacity: 0.6;">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <i class="fas fa-info-circle" style="color: #ffbb44; font-size: 24px; margin-right: 10px;"></i>
                    Por favor, preencha todos os campos obrigatórios:
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-fechar3" data-dismiss="modal">
                        <i class="fas fa-undo"></i> Voltar
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script src="js/newpdw.js"></script>
</body>
</html>