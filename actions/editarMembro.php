<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1"/>
  <title>Editar Cadastro - Comunhão Rara</title>

  <link rel="icon" type="image/png" href="assets/image_logo2.jpeg"/>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../css/cadastromembros.css"/> 

  <!-- Flatpickr para data -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css" />
</head>

<body>

<h1 class="h1_2">Atualize seus dados</h1>

<form id="form-membros" method="POST" novalidate action="">
  <div class="form-section">

    <h2>Informações Pessoais</h2>

    <!-- Hidden para ID (preenchido via JS) -->
    <input type="hidden" id="id" name="id" value="" />

    <label>CPF:</label>
    <input type="text" id="cpf" name="cpf" value="" readonly />

    <label>Nome completo:</label>
    <input type="text" id="nome" name="nome" value="" required />

    <label>Data de nascimento:</label>
    <input type="text" id="data_nascimento" name="data_nascimento"
           class="form-control" placeholder="DD/MM/YYYY" value="" required />

    <label>Gênero:</label>
    <select id="genero" name="genero">
      <option value="masculino">Masculino</option>
      <option value="feminino">Feminino</option>
    </select>

    <label>CEP:</label>
    <input type="text" id="cep" name="cep" value="" />

    <label>Rua:</label>
    <input type="text" id="rua" name="rua" value="" />

    <label>Número:</label>
    <input type="text" id="numero" name="numero" value="" />

    <label>Bairro:</label>
    <input type="text" id="bairro" name="bairro" value="" />

    <label>Cidade:</label>
    <input type="text" id="cidade" name="cidade" value="" />

    <label>Estado:</label>
    <input type="text" id="estado" name="estado" value="" />

    <label>Complemento:</label>
    <input type="text" id="complemento" name="complemento" value="" />

    <label>Telefone:</label>
    <input type="text" id="numero_telefone" name="numero_telefone" value="" />

    <label>Email:</label>
    <input type="email" id="email" name="email" value="" />

    <!-- Campos adicionais que faltavam -->
    <label>Estado Civil:</label>
    <select id="estado_civil" name="estado_civil">
      <option value="solteiro">Solteiro</option>
      <option value="casado">Casado</option>
      <!-- Adicione mais opções conforme necessário -->
    </select>

     <label>Qual é a celula?</label>
            <select id="celula" name="celula" required>
                <option value="SaoRoque">São Roque</option>
                <option value="vpg">Vargem Grande Paulista</option>
                <option value="jundiai">Jundiaí</option>
                <option value="goias">Goias</option>
            </select>

    <label>Tem filhos?</label>
    <select id="tem_filhos" name="tem_filhos">
      <option value="sim">Sim</option>
      <option value="nao">Não</option>
    </select>

    <div id="quantos-filhos-div" style="display: none;" class="col-md-12">
      <label>Quantos filhos?</label>
      <input type="number" id="quantos" name="quantos" value="" min="0" />
    </div>

    <label>Avançai?</label>
    <select id="avancai" name="avancai">
      <option value="sim">Sim</option>
      <option value="nao">Não</option>
    </select>

    <label>Gabinete?</label>
    <select id="gabinete" name="gabinete">
      <option value="sim">Sim</option>
      <option value="nao">Não</option>
    </select>

    <button type="submit" class="botao-xente">
      Salvar alterações
    </button>

  </div>
</form>

<footer class="site-footer fade-in">
  <p>© 2026 <strong>Comunhão Rara</strong> - Cotia, SP</p>
</footer>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/pt.js"></script>
<script src="../js/editarMembro.js"></script> <!-- Ajuste o path se necessário -->

</body>
</html>