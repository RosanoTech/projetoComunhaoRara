// É preciso criar uma função para carregar os dados. Function carrega dados, recebe cpf.
//Carrega dados na tela de edição por CPF.

function carregaDados(){
    const params = new URLSearchParams(window.location.search);
    const cpf = params.get('cpf');

  console.log(cpf); // 19271355598
    $.ajax({
        type: 'POST',//método
        url:'../admin/loadMembros.php',
        cache: false,
        //dataType: 'JSON'
        //data: 'usuario='+usuario+'senha='+senha,
        data: { cpf: cpf },

        success:  function(e){
            var r=e;
            console.log(r);

            console.log("entrei no ajax");
            console.log(e);

            
                console.log('Sucesso 1');
               //setTextoNoAlert('alert btn-success text-center', 'Sucesso!');
               //await mostrarModalSucesso();

                setTimeout("window.location.href='administrativo.php'",3000);

            
            if(e=='2'){ 
                console.log('erro 2');
                //setTextoNoAlert('alert btn-danger text-center','Erro no Login!');
                //alert('erro');
                 //await mostrarModalErroGenerico();
            }       
            }
    })

}

carregaDados();



// Carregar Esses dados retornados na tela (variavel r) fazer a
// função salvar
// criar o php para essa função salvar
//salvar no banco