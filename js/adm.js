// Inicializando o jsPDF
const {jsPDF} = window.jspdf;
const doc = new jsPDF();
var obj;
var t;
var dadosObj = [];
var graficos =  {};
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

      criarGraficoDonut({
        canvasId: "graficoAvancai",
        titulo: "AVANÇAI",
        sim: dadosObj.filter(m => m.avancai === "sim").length,
        nao: dadosObj.filter(m => m.avancai === "nao").length,
        totalSimId: "totalSimAvancai",
        totalNaoId: "totalNaoAvancai"
      });

      criarGraficoDonut({
        canvasId: "graficoGabinete",
        titulo: "GABINETE",
        sim: dadosObj.filter(m => m.gabinete === "sim").length,
        nao: dadosObj.filter(m => m.gabinete === "nao").length,
        totalSimId: "totalSimGabinete",
        totalNaoId: "totalNaoGabinete"
      });


      criarGraficoDonut({
    canvasId: "graficoTotalMembros",
    titulo: "TOTAL DE MEMBROS",
    sim: dadosObj.length,
    nao: 0,
    totalSimId: "totalMembros",
    totalNaoId: null,
    cores: {
        sim: "#2ecc71",
        nao: "#2ecc71"
    }
});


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
  console.log(membro);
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
    $('#editcelula').val(membro.celula);
    $("#editTemFilhos").val(membro.tem_filhos);
    $("#editquantos").val(membro.quantos);
    $("#editAvancai").val(membro.avancai);
    $("#editGabinete").val(membro.gabinete);
    carregarCelulasEditar(membro.celula);

    // TRATAMENTO DA DATA: "1990-05-19 00:00:00" -> "19/05/1990"
    if (membro.data_nascimento && membro.data_nascimento !== "0000-00-00 00:00:00") {
        // Separa a data da hora e divide os elementos do ano-mes-dia
        const partesData = membro.data_nascimento.split(" ")[0].split("-"); 
        const dataBr = `${partesData[2]}/${partesData[1]}/${partesData[0]}`; // '19/05/1990'
        $("#editDataNascimento").val(dataBr);
    } else {
        $("#editDataNascimento").val("");
    }

    /*if(membro.celula ){
      const select = document.getElementById('editcelula');
        select.value = membro.celula;
            
    }*/


    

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
  
  console.log("Vendo os dados que vão para editar");
  console.log(dados);
  if (dataFormatadaParaEnvio) {
    // Substitui o valor da data_nascimento codificado na URL pelo valor em formato americano
    dados = dados.replace(/data_nascimento=[^&]*/, "data_nascimento=" + encodeURIComponent(dataFormatadaParaEnvio));
  }

  console.log("DADOS ENVIADOS JÁ FORMATADOS:", dados);

  if (loading) {
    loading.style.display = "flex";
  }

  $.ajax({
    url: "../admin/editar.php",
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

// Função auxiliar (adicione apenas uma vez no arquivo)
function carregarImagem(url) {

    return new Promise((resolve) => {

        const img = new Image();
        img.crossOrigin = "Anonymous";

        img.onload = () => {

            const canvas = document.createElement("canvas");
            canvas.width = img.width;
            canvas.height = img.height;

            const ctx = canvas.getContext("2d");
            ctx.drawImage(img, 0, 0);

            resolve(canvas.toDataURL("image/jpeg"));

        };

        img.onerror = () => {

            console.warn("Não foi possível carregar a logo.");
            resolve(null);

        };

        img.src = url;

    });

}

async function gerarPDF() {

    const btn = document.getElementById("btnGerar");

    if (btn) {
        btn.innerText = "Gerando...";
        btn.disabled = true;
    }

    const { jsPDF } = window.jspdf;
    const doc = new jsPDF();

    const membros = dadosObj;

    if (!membros || membros.length === 0) {

        alert("Nenhum membro encontrado para gerar o PDF.");

        if (btn) {
            btn.innerText = "Gerar PDF";
            btn.disabled = false;
        }

        return;
    }

    const larguraPagina = doc.internal.pageSize.getWidth();
    const centroX = larguraPagina / 2;

    try {

        // ============================
        // ALTERAÇÃO
        // Logo local (evita erro de CORS)
        // Coloque a imagem em:
        // ../assets/image_logo2.jpeg
        // ============================
        const urlLogo = "https://raravgp.com.br/assets/image_logo2.jpeg";

        const base64Logo = await carregarImagem(urlLogo);

        let startYPos = 20;

        if (base64Logo) {

            const larguraLogo = 50;
            const alturaLogo = 25;

            const xLogo = centroX - (larguraLogo / 2);

            doc.addImage(
                base64Logo,
                "JPEG",
                xLogo,
                10,
                larguraLogo,
                alturaLogo
            );

            startYPos = 10 + alturaLogo + 8;
        }

        // ============================
        // ALTERAÇÃO
        // Título
        // ============================

        doc.setFont("helvetica", "bold");
        doc.setFontSize(18);
        doc.setTextColor("#FF0000");

        doc.text("Lista de Membros", centroX, startYPos, {
            align: "center"
        });

        // ============================
        // ALTERAÇÃO
        // Data e quantidade de membros
        // ============================

        doc.setFontSize(10);
        doc.setFont("helvetica", "normal");
        doc.setTextColor(70);

        const hoje = new Date().toLocaleDateString("pt-BR");

        doc.text(
            `Data: ${hoje}    |    Total de membros: ${membros.length}`,
            centroX,
            startYPos + 8,
            { align: "center" }
        );

        const colunas = [
            "ID",
            "Nome",
            "CPF",
            "Assinatura"
        ];

        const linhas = membros.map(membro => {

            // ============================
            // ALTERAÇÃO
            // CPF protegido contra valores inválidos
            // ============================

            const cpf = String(membro.cpf || "")
                .replace(/\D/g, "");

            const cpfFormatado =
                cpf.length === 11
                    ? cpf.replace(
                        /(\d{3})(\d{3})(\d{3})(\d{2})/,
                        "$1.$2.$3-$4"
                    )
                    : cpf;

            return [

                membro.id,
                membro.nome,
                cpfFormatado,
                ""

            ];

        });

        doc.autoTable({

            // ============================
            // ALTERAÇÃO
            // Tabela começa abaixo da data
            // ============================

            startY: startYPos + 15,

            head: [colunas],

            body: linhas,

            theme: "grid",

            headStyles: {

                fillColor: [52, 73, 94],
                textColor: 255

            },

            // ============================
            // ALTERAÇÃO
            // Larguras ajustadas
            // ============================

            columnStyles: {

                0: {
                    cellWidth: 12,
                    halign: "center"
                },

                1: {
                    cellWidth: 78
                },

                2: {
                    cellWidth: 35
                },

                3: {
                    cellWidth: 65
                }

            },

            styles: {

                minCellHeight: 12,
                valign: "middle",
                fontSize: 10

            },

            // ============================
            // ALTERAÇÃO
            // Numeração das páginas
            // ============================

            didDrawPage: function (data) {

                const pagina = doc.internal.getNumberOfPages();

                doc.setFontSize(9);

                doc.text(

                    "Página " + pagina,

                    larguraPagina - 20,

                    doc.internal.pageSize.getHeight() - 8

                );

            }

        });

        doc.save("lista_de_membros.pdf");

    } catch (error) {

        console.error(error);
        alert("Erro ao gerar PDF.");

    } finally {

        if (btn) {

            btn.innerText = "Gerar PDF";
            btn.disabled = false;

        }

    }

}

// ======================================
// 📊 GRÁFICO AVANÇAI
// ======================================

function criarGraficoDonut({
    canvasId,
    titulo,
    sim,
    nao,
    totalSimId,
    totalNaoId,
    cores = {
        sim: "#2ecc71",
        nao: "#e74c3c"
    },
    borderColor = "#1b1b1b",
    borderWidth = 4,
    hoverOffset = 18,
    cutout = "68%"
}) {
    const ctx = document.getElementById(canvasId);
    const totalSimElement = document.getElementById(totalSimId);
    const totalNaoElement = document.getElementById(totalNaoId);

    // Atualiza as legendas
    if (totalSimElement) {
        totalSimElement.textContent = sim + " membros";
    }

    if (totalNaoElement) {
        totalNaoElement.textContent = nao + " membros";
    }

    if (!ctx) {
        console.error(`Canvas com ID "${canvasId}" não encontrado`);
        return;
    }

    // Verifica se o gráfico já existe e atualiza
    if (window.graficos && window.graficos[canvasId]) {
        window.graficos[canvasId].data.datasets[0].data = [sim, nao];
        window.graficos[canvasId].update();
        return;
    }

    // Cria o objeto global para armazenar os gráficos se não existir
    if (!window.graficos) {
        window.graficos = {};
    }

    // Cria o novo gráfico
    window.graficos[canvasId] = new Chart(ctx, {
        type: "doughnut",
        data: {
            labels: ["Sim", "Não"],
            datasets: [{
                data: [sim, nao],
                backgroundColor: [cores.sim, cores.nao],
                borderColor: borderColor,
                borderWidth: borderWidth,
                hoverOffset: hoverOffset,
                cutout: cutout
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                },
                title: {
                    display: true,
                    text: titulo,
                    color: "#ffffff",
                    font: {
                        size: 18
                    }
                }
            }
        }
    });
}

// Função para criar todos os gráficos de uma vez
function criarTodosGraficos(dados) {
    // Exemplo de dados para os gráficos
    const configs = [
        {
            canvasId: "graficoAvancai",
            titulo: "AVANÇAI",
            sim: dados?.avancai?.sim || 0,
            nao: dados?.avancai?.nao || 0,
            totalSimId: "totalSimAvancai",
            totalNaoId: "totalNaoAvancai"
        },
        {
            canvasId: "graficoGabinete",
            titulo: "GABINETE",
            sim: dados?.gabinete?.sim || 0,
            nao: dados?.gabinete?.nao || 0,
            totalSimId: "totalSimGabinete",
            totalNaoId: "totalNaoGabinete"
        }
    ];

    configs.forEach(config => criarGraficoDonut(config));
}

// Exemplo de uso com dados
const dadosExemplo = {
    avancai: {
        sim: 15,
        nao: 5
    },
    gabinete: {
        sim: 20,
        nao: 8
    }
};

// Chamar a função quando a página carregar
document.addEventListener('DOMContentLoaded', function() {
    // Aqui você pode buscar os dados de uma API ou usar dados estáticos
    criarTodosGraficos(dadosExemplo);
});

// Função para atualizar um gráfico específico dinamicamente
function atualizarGrafico(canvasId, novosDados) {
    const { sim, nao, totalSimId, totalNaoId } = novosDados;
    
    // Atualiza os textos das legendas
    const totalSimElement = document.getElementById(totalSimId);
    const totalNaoElement = document.getElementById(totalNaoId);
    
    if (totalSimElement) {
        totalSimElement.textContent = sim + " membros";
    }
    
    if (totalNaoElement) {
        totalNaoElement.textContent = nao + " membros";
    }
    
    // Atualiza o gráfico se existir
    if (window.graficos && window.graficos[canvasId]) {
        window.graficos[canvasId].data.datasets[0].data = [sim, nao];
        window.graficos[canvasId].update();
    }
}

function carregarCelulasEditar(celulaSelecionada) {

    $.ajax({
        url: '../actions/carregaCelula.php',
        type: 'GET',
        dataType: 'json',

        success: function(celulas) {

            const select = $('#editcelula');

            select.empty();

            select.append(
                '<option value="">Selecione a célula</option>'
            );

            celulas.forEach(function(celula) {

                const selected =
                    String(celula.id) === String(celulaSelecionada)
                        ? 'selected'
                        : '';

                select.append(`
                    <option value="${celula.id}" ${selected}>
                        ${celula.nome}
                    </option>
                `);
            });
        },

        error: function(xhr, status, error) {

            console.error(
                'Erro ao carregar células:',
                error
            );

            $('#editcelula').html(
                '<option value="">Erro ao carregar células</option>'
            );
        }
    });
}