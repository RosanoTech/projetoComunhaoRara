// =========================================================
// HELPERS
// =========================================================

function debounce(fn, delay) {
  let timer = null;

  return function (...args) {
    clearTimeout(timer);
    timer = setTimeout(() => fn.apply(this, args), delay);
  };
}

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
// FUNÇÃO PARA VERIFICAR CPF EM TEMPO REAL
// =========================================================

function verificarCpfDuplicidade(cpf) {
  // Remove formatação para enviar apenas números
  const cpfLimpo = cpf.replace(/\D/g, '');

  // Se o CPF tiver menos de 11 dígitos, não faz a verificação
  if (cpfLimpo.length < 11) {
    return;
  }

  $.ajax({
    url: 'verificaDuplicidadeCadMembros.php',
    method: 'POST',
    data: { cpf: cpfLimpo },
    timeout: 15000,

    success: function (resposta) {
      resposta = resposta.toString().trim();

      // Se o CPF já existe (resposta '3'), mostra a modal
      if (resposta === '3') {
        // Verifica se a modal já está aberta para não abrir várias vezes
        if (!$('#mostrarModalCpfDuplicado').hasClass('show')) {
          mostrarModalCpfDuplicado();
        }
      }
    },

    error: function () {
      // Em caso de erro na verificação, não faz nada para não atrapalhar o usuário
      console.log('Erro ao verificar CPF');
    }
  });
}

// Versão com debounce para não fazer muitas requisições
const verificarCpfDebounced = debounce(function (cpf) {
  verificarCpfDuplicidade(cpf);
}, 500); // Aguarda 500ms após a digitação parar

// =========================================================
// DOCUMENT READY
// =========================================================

$(document).ready(function () {
  let ultimoCpfVerificado = "";

  // ====================== DATA DE NASCIMENTO ======================
  $('#data_nascimento').on('input keyup keypress change', function () {
    let valor = this.value.replace(/\D/g, '');

    if (valor.length > 8) {
      valor = valor.substring(0, 8);
    }

    let formatado = '';

    if (valor.length > 0) formatado += valor.substring(0, 2);
    if (valor.length > 2) formatado += '/' + valor.substring(2, 4);
    if (valor.length > 4) formatado += '/' + valor.substring(4, 8);

    if (this.value !== formatado) {
      this.value = formatado;
    }
  });
  // ================================================================

  function atualizarFilhos() {
    $('#quantos-filhos-div').toggle($('#tem_filhos').val() === 'sim');
  }

  atualizarFilhos();
  $('#tem_filhos').on('change', atualizarFilhos);

  // ================================================================
  // CPF - VERIFICAÇÃO EM TEMPO REAL
  // ================================================================

  // Opção 1: Verificar quando o usuário terminar de digitar (sair do campo)
  $('#cpf').on('blur', function () {
    const cpf = $(this).val();

    if (cpf.replace(/\D/g, '').length === 11) {
      verificarCpfDuplicidade(cpf);
    }
  });

  // Opção 2: Verificar enquanto digita (com debounce para não sobrecarregar)
  $('#cpf').on('input', function () {
    let v = this.value.replace(/\D/g, '');

    if (v.length > 11) v = v.slice(0, 11);

    v = v
      .replace(/(\d{3})(\d)/, '$1.$2')
      .replace(/(\d{3})(\d)/, '$1.$2')
      .replace(/(\d{3})(\d{1,2})$/, '$1-$2');

    this.value = v;

    // Verifica se o CPF está completo (11 dígitos)
    const cpfLimpo = v.replace(/\D/g, '');

    if (cpfLimpo.length === 11) {
      verificarCpfDebounced(cpfLimpo);
    }
  });
  // ================================================================

  // Telefone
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

  // CEP
  document.getElementById('cep').addEventListener('input', function () {
    this.value = this.value.replace(/[^0-9]/g, '');
    pesquisacep(this.value);
  });

  function pesquisacep(valor) {
    let cep = valor.replace(/[^0-9]/g, '');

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

  const pesquisarCepDebounced = debounce(function () {
    pesquisacep($('#cep').val());
  }, 500);

  $('#cep').on('blur', pesquisarCepDebounced);

  // Botão SIM do CPF duplicado
  $('.btn-sim4').on('click', function () {
    const cpf = $('#cpf').val().replace(/\D/g, '');
    const modalCpf = $('#mostrarModalCpfDuplicado');
    const botaoSim = $(this);

    botaoSim.prop('disabled', true).text('Enviando e-mail...');

    $.ajax({
      url: 'gerar_acesso.php',
      method: 'POST',
      data: { cpf: cpf },
      dataType: 'json',

      success: function (resposta) {
        if (resposta.status === 'success') {
          modalCpf.modal('hide');

          Swal.fire({
            icon: 'success',
            title: 'E-mail enviado!',
            text: 'Um link para edição foi enviado para o seu e-mail cadastrado (válido por 1 hora).',
            confirmButtonColor: '#3085d6'
          });
        } else {
          Swal.fire({
            icon: 'error',
            title: 'Erro!',
            text: resposta.message || 'Não foi possível enviar o e-mail de acesso.'
          });
        }
      },

      error: function () {
        Swal.fire({
          icon: 'error',
          title: 'Erro!',
          text: 'Falha na comunicação com o servidor.'
        });
      },

      complete: function () {
        botaoSim.prop('disabled', false).text('Sim');
      }
    });
  });

  // Carrega célula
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

// =========================================================
// SALVAR MEMBRO
// =========================================================

function salvarMembro(dados) {
  const botao = $('.botao-gradiente');

  botao.text('Salvando...');

  $.ajax({
    url: 'cadMembros.php',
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

function salvar() {
  const botao = $('.botao-gradiente');

  let dataDigitada = $('#data_nascimento').val();
  let dataFormatada = moment(dataDigitada, 'DD/MM/YYYY', true).format('YYYY-MM-DD');

  if (!moment(dataFormatada, 'YYYY-MM-DD', true).isValid()) {
    alert('Data inválida.');
    return;
  }

  let dados = $('#form-membros').serializeArray();

  dados = dados.map(item =>
    item.name === 'data_nascimento'
      ? { name: 'data_nascimento', value: dataFormatada }
      : item
  );

  const camposObrigatorios = ['cpf', 'nome', 'numero_telefone'];
  let camposVazios = dados.filter(item =>
    camposObrigatorios.includes(item.name) && item.value.trim() === ''
  );

  if (camposVazios.length > 0) {
    mostrarModalCamposObrigatorios();
    return;
  }

  const campoCpf = $('#cpf').val().replace(/\D/g, '');

  // Verifica novamente se o CPF é duplicado antes de salvar
  botao.prop('disabled', true).text('Enviando...');

  $.ajax({
    url: 'verificaDuplicidadeCadMembros.php',
    method: 'POST',
    data: { cpf: campoCpf },
    timeout: 15000,

    success: function (resposta) {
      resposta = resposta.toString().trim();

      if (resposta === '3') {
        mostrarModalCpfDuplicado();
        botao.prop('disabled', false).text('Enviar Cadastro');
        return;
      }

      if (resposta === '2') {
        salvarMembro(dados);
        return;
      }

      mostrarModalErroGenerico();
      botao.prop('disabled', false).text('Enviar Cadastro');
    },

    error: function () {
      mostrarModalErroGenerico();
      botao.prop('disabled', false).text('Enviar Cadastro');
    }
  });
}

// =========================================================
// REGRAS ADICIONAIS
// =========================================================

window.addEventListener('DOMContentLoaded', function () {
  $('#nome, #cidade, #estado').on('input', function () {
    this.value = this.value.replace(/[^A-Za-zÀ-ÖØ-öø-ÿ\s]/g, '');
  });
});