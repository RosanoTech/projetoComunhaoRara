//NÃO SEI PQ ESSA FUNÇÃO EXISTE, SENDO QUE EU JÁ TENHO UMA QUE DELETA, MAS VOU DEIXAR.





function deletarDadosUsuario() {
  console.log("Deletar Dados do usuário");      
  console.log('id=' + idEditar);

  alertify.confirm(
    'Essa ação não poderá ser desfeita. Você deseja deletar?',
    function (e) {
      if (e) {
        console.log('Sim');
        $.ajax({
          type: 'POST',
          url: 'excluir.php',
          cache: false,
          data: { id: idEditar },
          success: function (d) {
            console.log("entrei no ajax");
            console.log(d);
            if (String(d).trim() === '3') {
              setTextoNoAlert('alert btn-success text-center text-white textWhite', 'Sucesso ao Deletar!');
              setTimeout(() => limpar(), 6000);
              setTimeout(() => window.location.href = 'administrativo.php', 7000);
            } else {
              setTextoNoAlert('alert btn-danger text-center text-white textWhite', 'Erro ao Deletar!');
              setTimeout(() => limpar(), 9000);
              setTimeout(() => window.location.href = 'administrativo.php', 10000);
            }
          }
        });
      }
    }
  ).set('labels', { ok: 'Sim', cancel: 'Não' });x

  // Estilização dos botões...
  const header = document.querySelector('.ajs-header');
  if (header) header.textContent = 'Confirmação';

  const botaoSim = document.querySelector('.ajs-ok');
  if (botaoSim) {
    botaoSim.style.backgroundColor = '#28a745';
    botaoSim.style.color = 'white';
    botaoSim.style.borderRadius = '5px';
    botaoSim.addEventListener('mouseover', () => botaoSim.style.backgroundColor = '#218838');
    botaoSim.addEventListener('mouseout',  () => botaoSim.style.backgroundColor = '#28a745');
  }

  const botaoNao = document.querySelector('.ajs-cancel');
  if (botaoNao) {
    botaoNao.style.backgroundColor = '#dc3545';
    botaoNao.style.color = 'white';
    botaoNao.style.borderRadius = '5px';
    botaoNao.addEventListener('mouseover', () => botaoNao.style.backgroundColor = '#c82333');
    botaoNao.addEventListener('mouseout',  () => botaoNao.style.backgroundColor = '#dc3545');
  }
}
