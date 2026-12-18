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