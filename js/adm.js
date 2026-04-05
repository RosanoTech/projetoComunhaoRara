var obj;
var t;
var dadosObj = [];
var idEditar;
var membroSelecionado = null;
var acaoAtual = null;
var idExcluir;

console.log('Comecei');

// ==============================
// 📋 Carregar lista de membros
// ==============================
function carregarMembros() {
  obj = "dadosMembros.php";
  $.getJSON(obj, { format: "json" })
    .done(function (data) {
      console.log(data);

      dadosObj = data; // salva para usar depois

      if ($.fn.DataTable.isDataTable("#tabelaMembros")) {
        $("#tabelaMembros").DataTable().clear().destroy();
      }

      t = $("#tabelaMembros").DataTable({
        data: data,
        dom: 't', // remove barra de pesquisa padrão
        paging: false,
        searching: true,
        info: false,
        columns: [
          { data: "id" },
          { data: "nome" },
          { data: "cpf" },
          {
            data: null,
            createdCell: function (td, cellData, rowData) {
              $(td).addClass("text-center");
              $(td).html(`
                <div class="btn-group">
                  <button class="btn btn-sm btn-primary" onclick="editar(${rowData.id})">
                    <i class="bi bi-pencil"></i> Editar
                  </button>
                  <button class="btn btn-sm btn-danger" data-toggle="modal" data-target="#modalConfirmacao"
                          onclick="abrirModalConfirmacao(${rowData.id})">
                    <i class="bi bi-trash"></i> Excluir
                  </button>
                </div>
              `);
            }
          }
        ],
      });

      // 🔎 Integração com a barra de pesquisa customizada
      $("#searchInput").off("keyup").on("keyup", function () {
        t.search(this.value).draw();
      });

    });
}

carregarMembros();

// ==============================
// 💾 Salvar edição
// ==============================
function salvar() {
  if (!membroSelecionado) return alert("Nenhum membro selecionado.");

  const dados = {};
  $("#modalEditar .modal-body input").each(function () {
    const campo = $(this).attr("id").replace("edit", "").toLowerCase();
    dados[campo] = $(this).val();
  });

  dados.id = membroSelecionado.id;

  $.ajax({
    url: "dadosMembros.php",
    type: "POST",
    data: dados,
    success: function () {
      alert("Membro atualizado com sucesso!");
      $("#modalEditar").modal("hide");
      carregarMembros();
    },
    error: function () {
      alert("Erro ao atualizar o membro.");
    }
  });
}

// ==============================
// 🗑️ Excluir membro
// ==============================
function abrirModalConfirmacao(id) {
  idExcluir = id;
  console.log("id para excluir " + idExcluir);
}

function deletar() {
  $.ajax({
    type: 'POST',
    url: 'excluir.php',
    cache: false,
    data: { id: idEditar },
    success: function (d) {
      console.log("entrei no ajax");
      console.log(d);
      if (d == '3') {
        $('#modalConfirmacao').modal('hide');
        alert("Sucesso ao excluir");
        setTimeout("window.location.href='administrativo.php'", 7000);
      } else {
        $('#modalConfirmacao').modal('hide');
        alert("Erro ao excluir");
        setTimeout("window.location.href='administrativo.php'", 10000);
      }
    }
  });
}

function confirmarExclusao() {
  $.ajax({
    url: "dadosMembros.php",
    type: "POST",
    data: { id: membroSelecionado.id, acao: "excluir" },
    success: function () {
      alert("Membro excluído com sucesso!");
      carregarMembros();
    },
    error: function () {
      alert("Erro ao excluir o membro.");
    }
  });
}

// ==============================
// ➕ Criar / Editar membro
// ==============================
function criarCadastro() {
  membroSelecionado = null;
  $("#modalEditar input").val("");
  $("#modalEditar").modal("show");
}

function editar(id) {
  idEditar = id;
  console.log(idEditar);
  membroSelecionado = dadosObj.find(m => m.id == id);
  if (!membroSelecionado) return alert("Membro não encontrado.");

  $.each(membroSelecionado, function (key, valor) {
    $(`#edit${key.charAt(0).toUpperCase() + key.slice(1)}`).val(valor).trigger("change");
  });

  $("#modalEditar").modal("show");
}

$('#tabelaMembros').on('click', 'tr', function () {
  var dado = t.row($(this)).data();
  console.log(dado);
  $.each(dado, function (key, valor) {
    if (key == 'id') {
      idEditar = valor;
    }
    $('.' + key).val(valor).trigger('change');
  });
});

// ==============================
// ✏️ Editar dados do usuário
// ==============================

function editarDadosUsuario() {
  const loading = document.getElementById("loading");

  const cpf = $("#editCPF").val();
  const nome = $("#editNome").val();
  const telefone = $("#editTelefone").val();

  // 🔴 VALIDAÇÃO (ANTES do loading)
  if (!cpf || !nome || !telefone) {
    $("#minhaModal3").modal("show");
    return;
  }

  // ✅ A PARTIR DAQUI VAI SALVAR → MOSTRA LOADING
  loading.style.display = "flex";

  $.ajax({
    url: "editarMembro.php", // ou o endpoint que você usa
    type: "POST",
    data: $("#form-membros").serialize(),
    success: function (res) {
      loading.style.display = "none";
      $("#modalEditar").modal("hide");
      $("#minhaModal").modal("show"); // sucesso
      $("#tabelaMembros").DataTable().ajax.reload(null, false);
    },
    error: function () {
      loading.style.display = "none";
      $("#minhaModal2").modal("show"); // erro
    }
  });
}


// ==============================
// 🏠 Funções de CEP
// ==============================

// Limpa os campos da modal editar
function limpaFormularioCepEditar() {
  $("#editRua").val("");
  $("#editBairro").val("");
  $("#editCidade").val("");
  $("#editEstado").val("");
}

// Callback do ViaCEP
function meu_callback_editar(conteudo) {
  if (!("erro" in conteudo)) {
    $("#editRua").val(conteudo.logradouro || '');
    $("#editBairro").val(conteudo.bairro || '');
    $("#editCidade").val(conteudo.localidade || '');
    $("#editEstado").val(conteudo.uf || '');
  } else {
    limpaFormularioCepEditar();
    alert("CEP não encontrado.");
  }
}

// Função principal de pesquisa do CEP
function pesquisacepEditar(valor) {
  var cep = valor.replace(/\D/g, "");
  if (cep !== "") {
    var validacep = /^[0-9]{8}$/;
    if (validacep.test(cep)) {
      // Mostra "..." enquanto busca
      $("#editRua").val("...");
      $("#editBairro").val("...");
      $("#editCidade").val("...");
      $("#editEstado").val("...");

      var script = document.createElement("script");
      script.src = "https://viacep.com.br/ws/" + cep + "/json/?callback=meu_callback_editar";
      document.body.appendChild(script);
    } else {
      limpaFormularioCepEditar();
      alert("Formato de CEP inválido.");
    }
  } else {
    limpaFormularioCepEditar();
  }
}

// Evento automático no campo CEP (executa ao sair do campo)
$(document).ready(function () {
  $("#editCEP").on("blur", function () {
    pesquisacepEditar(this.value);
  });

  // Máscara simples de CEP (xxxxx-xxx)
  $("#editCEP").on("input", function () {
    this.value = this.value.replace(/\D/g, "").replace(/^(\d{5})(\d{3})$/, "$1-$2");
  });
});


function mostrarModal(idModal) {
  const $modal = $(idModal);
  $modal.modal('show');

  // foco no título para acessibilidade
  $modal.on('shown.bs.modal', function () {
    $modal.find('.modal-title').first().focus();
  });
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

