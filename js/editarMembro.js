//Editar do pastor, pegar do servidor
// Arrrummar a função pq estragamos

// É preciso criar uma função para carregar os dados. Function carrega dados, recebe cpf.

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














/*console.log("Entrei aqui");
//editarMembro.php?cpf= 37072303847


const urlParams = new URLSearchParams(window.location.search);

// Obtém o valor do parâmetro 'cpf'
const cpf = urlParams.get('cpf'); // Limpar o espaço antes e depois da variavel cpf

// Exibe o CPF no console (ou use a variável como necessário)
console.log(cpf);


 $.ajax({
        type: 'POST',//método
        url:'loadMembros.php',
        cache: false,
        //dataType: 'JSON',
        data: { cpf: cpf },


        success: async function(e){
            
            console.log("entrei no ajax");
            console.log(e);
            
            
                 
            },

    error: function (xhr, status, error) {
        console.error("Erro no AJAX:");
        console.log(xhr.responseText);
    }
    });
*/
