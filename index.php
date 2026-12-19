<?php
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Igreja Comunhão Rara</title>
  <link rel="icon" type="image/jpeg" href="assets/image_logo2.jpeg" />
  <link rel="stylesheet" href="css/style.css">
  <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@400;700&display=swap" rel="stylesheet">
</head>

<body>

  <canvas id="fireCanvas"></canvas>

  <header class="site-header fade-in">
    <div class="container header-flex">
      <img src="assets/image_logo2.jpeg" alt="Logo Comunhão Rara" class="logo flame-border">
      <nav class="nav-links">
        <a href="login.php">🔥 Login</a>
      </nav>
    </div>
  </header>

  <section class="hero">
    <video autoplay muted loop playsinline class="hero-video">
      <source src="assets/fire.mp4" type="video/mp4" />
    </video>

    <div class="overlay"></div>

    <div class="hero-content">
      <img src="assets/image_logo2.jpeg" alt="Logo Comunhão Rara" class="hero-logo flame-effect">
      <h1 class="typing-text">Curados, para curar</h1>
      <p class="verse" id="versiculo"></p>
      <br>
      <a href="actions/cadastroMembros.php" class="btn fire-button">🔥 Cadastrar-se</a>
    </div>
  </section>

  <footer class="site-footer fade-in">
    © 2025 Comunhão Rara - Todos os direitos reservados.<br>
    <small style="color: #ff4444;">
      Desenvolvido por
      <a href="https://github.com/RosanoTech" target="_blank" style="color: #ff7777; text-decoration: none;">Gustavo Rosano</a>
    </small>
  </footer>

  <script src="js/versiculos.js"></script>
</body>

</html>