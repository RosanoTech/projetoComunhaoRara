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

      dadosObj = data;

      if ($.fn.DataTable.isDataTable("#tabelaMembros")) {
        $("#tabelaMembros").DataTable().clear().destroy();
      }

      t = $("#tabelaMembros").DataTable({

        data: data,
        dom: 't',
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

                  <button
                    class="btn btn-sm btn-primary btn-editar"
                    data-id="${rowData.id}"
                  >
                    Editar
                  </button>

                  <button
                    class="btn btn-sm btn-danger btn-excluir"
                    data-id="${rowData.id}"
                  >
                    Excluir
                  </button>

                </div>
              `);
            }
          }
        ],
      });

      $("#searchInput")
        .off("keyup")
        .on("keyup", function () {

          t.search(this.value).draw();
        });
    });
}

$(document).ready(function () {

  carregarMembros();
});

// ==========================================
// ⚡ BOTÃO EDITAR
// ==========================================
$('#tabelaMembros').on('click', '.btn-editar', function (e) {

  e.stopPropagation();

  var id = $(this).data('id');

  idEditar = id;

  console.log("Editando ID:", idEditar);

  membroSelecionado = dadosObj.find(m => m.id == id);

  if (!membroSelecionado) {
    alert("Membro não encontrado.");
    return;
  }

  // PREENCHE O FORMULÁRIO
  $.each(membroSelecionado, function (key, valor) {

    if ($("#" + key).length) {

      $("#" + key)
        .val(valor)
        .trigger("change");
    }
  });

  console.log("Membro carregado:", membroSelecionado);

  $("#modalEditar").modal("show");
});

// ==========================================
// ⚡ BOTÃO EXCLUIR
// ==========================================
$('#tabelaMembros').on('click', '.btn-excluir', function (e) {

  e.stopPropagation();

  var id = $(this).data('id');

  idExcluir = id;

  console.log("Preparando exclusão:", idExcluir);

  $("#modalConfirmacao").modal("show");
});

// ==========================================
// ✏️ EDITAR MEMBRO
// ==========================================
function editarDadosUsuario() {

  const loading = document.getElementById("loading");

  const cpf = $("#cpf").val();
  const nome = $("#nome").val();
  const telefone = $("#numero_telefone").val();

  // VALIDAÇÃO
  if (!cpf || !nome || !telefone) {

    $("#minhaModal3").modal("show");

    return;
  }

  const dados = $("#form-membros").serialize();

  console.log("DADOS ENVIADOS:");
  console.log(dados);

  if (loading) {
    loading.style.display = "flex";
  }

  $.ajax({

    url: "./editar.php",

    type: "POST",

    data: dados,

    success: function (res) {

      console.log("RESPOSTA PHP:", res);

      if (loading) {
        loading.style.display = "none";
      }

      res = res.toString().trim();

      if (res == '3') {

        $("#modalEditar").modal("hide");

        $("#minhaModal").modal("show");

        carregarMembros();

      } else {

        console.log("Erro retorno PHP:", res);

        $("#minhaModal2").modal("show");
      }
    },

    error: function (xhr, status, error) {

      if (loading) {
        loading.style.display = "none";
      }

      console.log("STATUS:", status);
      console.log("ERRO:", error);
      console.log("RESPOSTA:", xhr.responseText);

      $("#minhaModal2").modal("show");
    }
  });
}

// ==========================================
// 🗑️ EXCLUIR MEMBRO
// ==========================================
function deletar() {

  if (!idExcluir) {

    alert("Nenhum ID selecionado.");

    return;
  }

  $.ajax({

    type: 'POST',

    url: '../actions/excluir.php',

    data: {
      id: idExcluir
    },

    success: function (d) {

      console.log("Resposta exclusão:", d);

      $('#modalConfirmacao').modal('hide');

      d = d.toString().trim();

      if (d == '3') {

        alert("Sucesso ao excluir");

        carregarMembros();

      } else {

        alert("Erro ao excluir.");
      }
    },

    error: function (xhr, status, error) {

      $('#modalConfirmacao').modal('hide');

      console.log(xhr.responseText);

      alert("Erro de comunicação com o servidor.");
    }
  });
}

// ==========================================
// 🏠 CEP
// ==========================================
function limpaFormularioCepEditar() {

  $("#rua").val("");
  $("#bairro").val("");
  $("#cidade").val("");
  $("#estado").val("");
}

function meu_callback_editar(conteudo) {

  if (!("erro" in conteudo)) {

    $("#rua").val(conteudo.logradouro || '');
    $("#bairro").val(conteudo.bairro || '');
    $("#cidade").val(conteudo.localidade || '');
    $("#estado").val(conteudo.uf || '');

  } else {

    limpaFormularioCepEditar();

    alert("CEP não encontrado.");
  }
}

function pesquisacepEditar(valor) {

  var cep = valor.replace(/\D/g, "");

  if (cep !== "") {

    var validacep = /^[0-9]{8}$/;

    if (validacep.test(cep)) {

      $("#rua").val("...");
      $("#bairro").val("...");
      $("#cidade").val("...");
      $("#estado").val("...");

      var script = document.createElement("script");

      script.src =
        "https://viacep.com.br/ws/" +
        cep +
        "/json/?callback=meu_callback_editar";

      document.body.appendChild(script);

    } else {

      limpaFormularioCepEditar();

      alert("Formato de CEP inválido.");
    }

  } else {

    limpaFormularioCepEditar();
  }
}

$(document).ready(function () {

  $("#cep").on("blur", function () {

    pesquisacepEditar(this.value);
  });

  $("#cep").on("input", function () {

    this.value = this.value
      .replace(/\D/g, "")
      .replace(/^(\d{5})(\d{3})$/, "$1-$2");
  });
});