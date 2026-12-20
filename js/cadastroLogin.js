// =========================================================
// CARREGA PERFIL
// =========================================================

$(function () {
  const $select = $('#perfil');

  // Força a cor preta no próprio select
  $select.css('color', '#000');

  $select.html('<option value="" style="color:#000;">Carregando...</option>');

  $.ajax({
    url: 'carregaPerfil.php',
    type: 'POST',
    dataType: 'json',

    success: function (perfis) {
      $select.html('<option value="" style="color:#000;">Selecione um perfil</option>');

      $.each(perfis, function (i, perfil) {
        
        if(String(perfil.id) === '3'){
          return;
        }
        
        let nome = perfil.perfil_nome;

        $select.append(
          // Definindo cor e fundo para garantir que apareça preto
          $('<option>', {
            value: perfil.id,
            text: nome.toUpperCase(),
            style: 'color: #000; background-color: #fff;'
          })
        );
      });
    },

    error: function (xhr, status, error) {
      console.error('Erro:', error);
      $select.html('<option value="" style="color:#000;">Erro ao carregar perfis</option>');
    }
  });
});

// =========================================================
// FUNÇÕES MOSTRAR MODAL
// =========================================================

function mostrarModal(idModal) {
  $(idModal).modal('show');
}

function mostrarModalSucesso() {
  mostrarModal('#minhaModal');
}

function mostrarModalErroGenerico() {
  mostrarModal('#minhaModal2');
}

function mostrarModalCamposObrigatorios() {
  mostrarModal('#minhaModal3');
}

function mostrarModalCpfDuplicado() {
  mostrarModal('#mostrarModalCpfDuplicado');
}

// =========================================================
// SALVAR NA TABELA LOGIN
// =========================================================

function salvarPerfil() {
  const botao = $('.botao-gradiente');

  // Validação do CPF: apenas números, exatamente 11 dígitos
  const cpfDigitado = $('#cpf').val().replace(/\D/g, '');

  if (!/^\d{11}$/.test(cpfDigitado)) {
    alert('CPF inválido. Digite apenas 11 números, sem letras.');
    $('#cpf').focus();
    return;
  }

  // Coleta os dados do formulário
  let dados = $('#form-membros').serializeArray();

  // Substitui o CPF pelo valor limpo (apenas números)
  dados = dados.map(item =>
    item.name === 'cpf' ? { name: 'cpf', value: cpfDigitado } : item
  );

  // Campos obrigatórios (conforme a modal diz)
  const camposObrigatorios = ['cpf', 'senha'];
  const camposVazios = dados.filter(item =>
    camposObrigatorios.includes(item.name) && !item.value.trim()
  );

  if (camposVazios.length > 0) {
    mostrarModalCamposObrigatorios();
    return;
  }

  // Envia para o servidor
  botao.prop('disabled', true).text('Salvando...');

  $.ajax({
    url: 'cadPerfil.php',
    method: 'POST',
    data: $.param(dados),
    dataType: 'json',
    timeout: 15000,

    success: function (resposta) {
      if (!resposta || !resposta.status) {
        mostrarModalErroGenerico();
        return;
      }

      if (resposta.status === 'success') {
        mostrarModalSucesso();
        $('#form-membros')[0].reset();
        return;
      }

      switch (resposta.code) {
        case 3:
          mostrarModalCamposObrigatorios();
          break;
        default:
          mostrarModalErroGenerico();
          break;
      }
    },

    error: function () {
      mostrarModalErroGenerico();
    },

    complete: function () {
      botao.prop('disabled', false).text('Enviar Cadastro');
    }
  });
}

// =========================================================
// REGRAS ADICIONAIS
// =========================================================

window.addEventListener('DOMContentLoaded', function () {
  // CPF: bloqueia letras e caracteres inválidos já na digitação
  $('#cpf').on('input', function () {
    this.value = this.value.replace(/[^0-9.-]/g, '');
  });
});