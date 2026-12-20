var  idEditar;

// ==============================
// 📋 Carregar lista de logins
// ==============================
function carregaLogin() {

  obj = "../actions/listarPerfil.php"; // <-- endpoint de LISTAGEM

  $.getJSON(obj, { format: "json" })

    .done(function (resposta) {

      console.log(resposta);

      dadosObj = resposta.data || [];

      if ($.fn.DataTable.isDataTable("#tabelaLogin")) {
        $("#tabelaLogin").DataTable().clear().destroy();
      }

      t = $("#tabelaLogin").DataTable({

        data: dadosObj,
        dom: 't',
        paging: false,
        searching: true,
        info: false,

        columns: [
          { data: "id" },
          { data: "cpf" },
          { data: "perfil_nome", title: "perfil" },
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

    })
    .fail(function (xhr, status, err) {
      console.error("Erro ao buscar lista:", status, err, xhr.responseText);
    });
}

$(document).ready(function () {
  carregaLogin();
});


//Função pra disparar a modal do botão editar


$('#tabelaLogin').on('click', '.btn-editar', function (e) {
  e.stopPropagation();

  var id = $(this).data('id');
  idEditar = id; // Mantém a sua variável global se precisar dela em outro lugar
  console.log("Editando ID:", idEditar);

  // Encontra o objeto do membro dentro do seu array de dados
  loginSelecionado = dadosObj.find(m => m.id == id);

  if (!loginSelecionado) {
    alert("Membro não encontrado.");
    return;
  }

  console.log("Membro carregado:",loginSelecionado);

  // Chamar a função correta que mapeia os campos novos com prefixo 'edit'
  abrirModalEditar(loginSelecionado); 
});

// FUNÇÃO QUE PREENCHE E ABRE A MODAL
function abrirModalEditar(login) {
  console.log(login);
    // Preenche os campos utilizando as IDs padronizadas com o prefixo 'edit'
    $("#editId").val(login.id);
    $("#cpf").val(login.cpf);
    
    
    carregaPerfilEditar(login.perfil);

    // Força o gatilho de mudança caso use máscaras ou plugins que dependam disso
    $(".modal-body input, .modal-body select").trigger("change");

    // Abre a modal na tela
    $("#modalEditar").modal("show");
}

function carregaPerfilEditar(perfilSelecionado) {
    console.log(perfilSelecionado);

    const $select = $('#perfil'); // ajuste o seletor se necessário

    $.ajax({
        url: '../actions/carregaPerfil.php',
        type: 'GET',
        dataType: 'json',

        success: function (perfis) {
            console.log(perfis);

            if (!Array.isArray(perfis)) {
                console.error('Resposta inválida:', perfis);
                return;
            }

            $select.html('<option value="" style="color:#000;">Selecione um perfil</option>');

            $.each(perfis, function (i, perfil) {
                
                if(String(perfil.id) === '3'){
                   return;
                
                }
                const nome = perfil.perfil_nome;
                const selecionado = String(perfil.id) === String(perfilSelecionado);

                $select.append(
                    $('<option>', {
                        value: perfil.id,
                        text: nome.toUpperCase(),
                        selected: selecionado,
                        style: 'color: #000; background-color: #fff;'
                    })
                );
            });

            // Garante que o valor fique selecionado (útil se perfilSelecionado for string/número)
            $select.val(String(perfilSelecionado));
        },

        error: function(xhr, status, error) {
            console.error('Erro ao carregar o perfil:', error);
            $('#perfil').html('<option value="">Erro ao carregar o perfil</option>');
        }
    });
}



//Função editar


function editarDadosUsuario() {

    const loading = document.getElementById("loading");

    // CAPTURA DOS CAMPOS
    const id = $("#editId").val();
    const cpf = $("#cpf").val().trim();
    const senha = $("#senha").val();
    const perfil = $("#perfil").val();

    // VALIDAÇÃO
    if (!id || !cpf || !senha || !perfil) {
        $("#minhaModal3").modal("show");
        return;
    }

    // SERIALIZA O FORMULÁRIO
    const dados = $("#form-membros").serialize();

    console.log("DADOS ENVIADOS PARA EDIÇÃO:");
    console.log(dados);

    if (loading) {
        loading.style.display = "flex";
    }

    $.ajax({

        url: "../admin/editarLogin.php",
        type: "POST",
        data: dados,

        success: function (res) {

            console.log("RESPOSTA PHP:", res);

            if (loading) {
                loading.style.display = "none";
            }

            res = res.toString().trim();

            if (res == "3") {

                $("#modalEditar").modal("hide");
                $("#minhaModal").modal("show");

                if (typeof carregarLogins === "function") {
                    carregarLogins();
                }

            } else {

                console.log("ERRO RETORNO PHP:", res);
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



//Função Excluir


function deletar() {

    if (!idExcluir) {
        alert("Nenhum ID selecionado.");
        return;
    }

    $.ajax({

        type: 'POST',

        url: '../admin/excluirLogin.php',

        data: {
            id: idExcluir
        },

        success: function (d) {

            console.log("Resposta exclusão:", d);

            d = d.toString().trim();

            $('#modalConfirmacao').modal('hide');

            if (d == '3') {

                alert("Sucesso ao excluir!");

                if (typeof carregarLogins === "function") {
                    carregarLogins();
                }

                idExcluir = null;

            } else {

                console.log("Erro retorno PHP:", d);

                alert("Erro ao excluir.");

            }
        },

        error: function (xhr, status, error) {

            $('#modalConfirmacao').modal('hide');

            console.log("STATUS:", status);
            console.log("ERRO:", error);
            console.log("RESPOSTA:", xhr.responseText);

            alert("Erro de comunicação com o servidor.");

        }

    });
}



var idExcluir = null;

$('#tabelaLogin').on('click', '.btn-excluir', function (e) {
    e.stopPropagation();

    idExcluir = $(this).data('id');

    console.log("Preparando exclusão:", idExcluir);

    $("#modalConfirmacao").modal("show");
});