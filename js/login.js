// =========================================================
// LOGIN
// =========================================================

function login() {
  console.log("aqui");

  var dados = $("#form-login").serialize();
  console.log(dados);

  var usuario = $("#username").val();
  console.log(usuario);

  var senha = $("#password").val();
  console.log(senha);

  $.ajax({
    type: 'POST', // método
    url: 'actions/valida.php',
    cache: false,
    //dataType: 'JSON'
    //data: 'usuario='+usuario+'senha='+senha,
    data: dados,

    success: async function (e) {
      var r = e;
      //console.log(r);

      console.log("entrei no ajax");
      console.log(e);

      if (e == '1') {
        console.log('Sucesso 1');
        //setTextoNoAlert('alert btn-success text-center', 'Sucesso!');
        await mostrarModalSucesso();

        setTimeout("window.location.href='admin/administrativo.php'", 3000);
      } else {
        console.log('erro 2');
        //setTextoNoAlert('alert btn-danger text-center','Erro no Login!');
        //alert('erro');
        await mostrarModalErroGenerico();
      }
    }
  });
}

// =========================================================
// HELPERS
// =========================================================

function setTextoNoAlert(classe, message) {
  $('.alert').attr('class', classe);
  $('#mensagem').text(message);
}

function mostrarModal(idModal) {
  return new Promise((resolve, reject) => {
    const $modal = $(idModal);

    $modal.modal('show');

    // foco no título para acessibilidade
    $modal.on('hidden.bs.modal', function () {
      resolve(true);
      $modal.off('hidden.bs.modal'); // remove o listener para não acumular
    });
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