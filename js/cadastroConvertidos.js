// =========================================================
// HELPERS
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

// =========================================================
// SALVAR MEMBRO
// =========================================================

function salvarMembro() {
  const botao = $('.botao-gradiente');

  // Coleta os dados do formulário
  const dados = $('#form-membros').serializeArray();

  // Campos obrigatórios (conforme a modal diz)
  const camposObrigatorios = ['nome', 'numero_telefone', 'cep'];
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
    url: 'cadConvertidos.php',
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
// MÁSCARA DE TELEFONE
// =========================================================

$(document).ready(function () {
  $('#numero_telefone').on('input', function () {
    let v = this.value.replace(/\D/g, '');

    if (v.length > 11) v = v.slice(0, 11);

    if (v.length <= 10) {
      v = v.replace(/(\d{2})(\d{4})(\d{0,4})/, '($1) $2-$3');
    } else {
      v = v.replace(/(\d{2})(\d{5})(\d{0,4})/, '($1) $2-$3');
    }

    this.value = v.trim().replace(/-$/, '');
  });

  // =========================================================
  // CEP — busca automática no ViaCEP
  // =========================================================

  function pesquisacep(valor) {
    const cep = valor.replace(/\D/g, '');

    if (cep.length !== 8) return;

    $.getJSON(`https://viacep.com.br/ws/${cep}/json/`)
      .done(function (dados) {
        if (dados.erro) {
          mostrarModalErroGenerico();
          return;
        }

        $('#rua').val(dados.logradouro || '');
        $('#bairro').val(dados.bairro || '');
        $('#cidade').val(dados.localidade || '');
        $('#estado').val(dados.uf || '');
      })
      .fail(function () {
        mostrarModalErroGenerico();
      });
  }

  // Busca ao sair do campo CEP
  $('#cep').on('blur', function () {
    pesquisacep($(this).val());
  });

  // Máscara simples do CEP (só números) enquanto digita
  $('#cep').on('input', function () {
    this.value = this.value.replace(/[^0-9]/g, '').slice(0, 8);
  });

  // =========================================================
  // REGRAS: nome / cidade / estado só aceitam letras
  // =========================================================

  $('#nome, #cidade, #estado').on('input', function () {
    this.value = this.value.replace(/[^A-Za-zÀ-ÖØ-öø-ÿ\s]/g, '');
  });
});

// =========================================================
// CARREGAR CÉLULAS
// =========================================================

$(document).ready(function () {
  $(function () {
    const $select = $('#celula');

    $select.html('<option value="">Carregando...</option>');

    $.ajax({
      url: 'carregaCelula.php',
      type: 'GET',
      dataType: 'json',

      success: function (celulas) {
        $select.html('<option value="">Selecione uma célula</option>');

        $.each(celulas, function (i, celula) {
          $select.append(
            $('<option>', {
              value: celula.id,
              text: celula.nome
            })
          );
        });
      },

      error: function (xhr, status, error) {
        console.error('Erro:', error);
        $select.html('<option value="">Erro ao carregar células</option>');
      }
    });
  });
});