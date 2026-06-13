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
// EVENTO DE CLIQUE NA TABELA
$('#tabelaMembros').on('click', '.btn-editar', function (e) {
  e.stopPropagation();

  var id = $(this).data('id');
  idEditar = id; // Mantém a sua variável global se precisar dela em outro lugar
  console.log("Editando ID:", idEditar);

  // Encontra o objeto do membro dentro do seu array de dados
  membroSelecionado = dadosObj.find(m => m.id == id);

  if (!membroSelecionado) {
    alert("Membro não encontrado.");
    return;
  }

  console.log("Membro carregado:", membroSelecionado);

  // Chamar a função correta que mapeia os campos novos com prefixo 'edit'
  abrirModalEditar(membroSelecionado); 
});

// FUNÇÃO QUE PREENCHE E ABRE A MODAL
function abrirModalEditar(membro) {
    // Preenche os campos utilizando as IDs padronizadas com o prefixo 'edit'
    $("#editId").val(membro.id);
    $("#editNome").val(membro.nome);
    $("#editCpf").val(membro.cpf);
    
    // Vincula o numero_telefone do banco ao input de telefone da modal
    $("#editTelefone").val(membro.numero_telefone).trigger("change");
    
    $("#editCEP").val(membro.cep);
    $("#editRua").val(membro.rua);
    $("#editBairro").val(membro.bairro);
    $("#editCidade").val(membro.cidade);
    $("#editEstado").val(membro.estado);
    
    // Novos campos padronizados
    $("#editEmail").val(membro.email);
    $("#editNumero").val(membro.numero);
    $("#editComplemento").val(membro.complemento);
    $("#editEstadoCivil").val(membro.estado_civil);
    $("#editTemFilhos").val(membro.tem_filhos);
    $("#editquantos").val(membro.quantos);
    $("#editAvancai").val(membro.avancai);
    $("#editGabinete").val(membro.gabinete);

    // TRATAMENTO DA DATA: "1990-05-19 00:00:00" -> "19/05/1990"
    if (membro.data_nascimento && membro.data_nascimento !== "0000-00-00 00:00:00") {
        // Separa a data da hora e divide os elementos do ano-mes-dia
        const partesData = membro.data_nascimento.split(" ")[0].split("-"); 
        const dataBr = `${partesData[2]}/${partesData[1]}/${partesData[0]}`; // '19/05/1990'
        $("#editDataNascimento").val(dataBr);
    } else {
        $("#editDataNascimento").val("");
    }

    // Força o gatilho de mudança caso use máscaras ou plugins que dependam disso
    $(".modal-body input, .modal-body select").trigger("change");

    // Abre a modal na tela
    $("#modalEditar").modal("show");
}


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
/*function editarDadosUsuario() {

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
}*/

function editarDadosUsuario() {
  const loading = document.getElementById("loading");

  // CORREÇÃO: Pegando os IDs certos da modal de edição
  const cpf = $("#editCpf").val();
  const nome = $("#editNome").val();
  const telefone = $("#editTelefone").val();

  // VALIDAÇÃO
  if (!cpf || !nome) { // Tirei o telefone da validação estrita porque no seu objeto de teste ele veio vazio ""
    $("#minhaModal3").modal("show");
    return;
  }

  // TRATAMENTO DA DATA PARA O ENVIO: "19/05/1990" -> "1990-05-19"
  const dataInput = $("#editDataNascimento").val();
  let dataFormatadaParaEnvio = "";
  
  if (dataInput) {
    const partes = dataInput.split("/");
    if (partes.length === 3) {
      dataFormatadaParaEnvio = `${partes[2]}-${partes[1]}-${partes[0]}`; // Formato AAAA-MM-DD
    }
  }

  // Serializa o formulário atual
  // Como o serialize pega o valor atual do input (que está em PT-BR), vamos ajustar a data na string final
  let dados = $("#form-membros").serialize();
  
  if (dataFormatadaParaEnvio) {
    // Substitui o valor da data_nascimento codificado na URL pelo valor em formato americano
    dados = dados.replace(/data_nascimento=[^&]*/, "data_nascimento=" + encodeURIComponent(dataFormatadaParaEnvio));
  }

  console.log("DADOS ENVIADOS JÁ FORMATADOS:", dados);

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
        
        if (typeof carregarMembros === "function") {
            carregarMembros(); // Recarrega a tabela
        }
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




function atualizarFilhos() {
    if ($('#editTemFilhos').val() === 'sim') {
        $('#divQuantos').show();
    } else {
        $('#divQuantos').hide();
    }
}

$('#editTemFilhos').on('change', atualizarFilhos);

$('#modalEditar').on('shown.bs.modal', function () {
    atualizarFilhos();
});