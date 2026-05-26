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
// FOCO / ACESSIBILIDADE (Bootstrap Modal)
// =========================================================

let ultimoFoco = null;

$(document).on('show.bs.modal', '.modal', function () {
  ultimoFoco = document.activeElement;
});

$(document).on('hidden.bs.modal', '.modal', function () {
  if (document.activeElement) {
    document.activeElement.blur();
  }
  if (ultimoFoco) {
    ultimoFoco.focus();
  }
});

// =========================================================
// DOCUMENT READY
// =========================================================

$(document).ready(function () {
  let ultimoCpfVerificado = "";
  //flatpickr('#data_nascimento', {
   // dateFormat: 'd/m/Y',
   // locale: 'pt',
   // allowInput: true,
  //});

  function atualizarFilhos() {
    $('#quantos-filhos-div').toggle($('#tem_filhos').val() === 'sim');
  }

  atualizarFilhos();
  $('#tem_filhos').on('change', atualizarFilhos);

  // CPF
  $('#cpf').on('input', function () {
    let v = this.value.replace(/\D/g, '');
    if (v.length > 11) v = v.slice(0, 11);

    v = v
      .replace(/(\d{3})(\d)/, '$1.$2')
      .replace(/(\d{3})(\d)/, '$1.$2')
      .replace(/(\d{3})(\d{1,2})$/, '$1-$2');

    this.value = v;
  });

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



  document.getElementById('cep').addEventListener('input', function () {
    this.value = this.value.replace(/[^0-9]/g, '');
    pesquisacep(this.value);
});

  // CEP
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
        console.log(resposta);
        if (resposta.status === 'success') {
          // Fecha o modal atual e mostra uma mensagem de sucesso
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
});

// =========================================================
// SALVAR MEMBRO (CORRIGIDO)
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

      // Erros tratados pelo backend
      switch (resposta.code) {
        case 3:
          mostrarModalCamposObrigatorios();
          break;

        case 4:
        case 5:
        case 2:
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
// FUNÇÃO SALVAR (PRINCIPAL)
// =========================================================

function salvar() {
  const botao = $('.botao-gradiente');

  let dataDigitada = $('#data_nascimento').val();
  let dataFormatada = moment(dataDigitada, 'DD/MM/YYYY', true)
    .format('YYYY-MM-DD');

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
// REGRAS DOS INPUTS
// =========================================================

function aplicarRegrasInputs() {
  $('#nome, #cidade, #estado').on('input', function () {
    this.value = this.value.replace(/[^A-Za-zÀ-ÖØ-öø-ÿ\s]/g, '');
  });

  $('#cpf, #numero_telefone').on('input', function () {
    this.value = this.value.replace(/[^0-9]/g, '');
  });
}

window.addEventListener('DOMContentLoaded', aplicarRegrasInputs);

// CPF
$('#cpf').on('input', function () {
  let raw = this.value.replace(/\D/g, '');
  let v = raw;
  if (v.length > 11) v = v.slice(0, 11);

  v = v
    .replace(/(\d{3})(\d)/, '$1.$2')
    .replace(/(\d{3})(\d)/, '$1.$2')
    .replace(/(\d{3})(\d{1,2})$/, '$1-$2');

  this.value = v;

  // Verificação automática ao preencher tudo
  // if (raw.length === 11 && raw !== ultimoCpfVerificado) {
  if (raw.length === 11) {
    ultimoCpfVerificado = raw;

    $.ajax({
      url: 'verificaDuplicidadeCadMembros.php',
      method: 'POST',
      data: { cpf: raw },
      success: function (resposta) {
        if (resposta.toString().trim() === '3') {
          mostrarModalCpfDuplicado();
        }
      }
    });
  }
})