function carregaDados() {

    console.log(cpf); // 19271355598

    $.ajax({
        type: 'POST',//método
        url: '../admin/loadMembros.php',
        cache: false,
        //dataType: 'JSON'
        //data: 'usuario='+usuario+'senha='+senha,
        data: { cpf: cpf },

        success: function (e) {
            var r = e;
            console.log(r);

            console.log("entrei no ajax");
            console.log(e);
            if (e && e.length > 0) {
                // Como os dados vêm dentro de um Array [{...}], pegamos o índice 0
                var membro = e[0];

                // Atualiza o título de boas-vindas
                $('#saudacaoNome').text('Olá, ' + membro.nome + '!');

                // Preenche os campos ocultos (Hidden)
                $('#inputId').val(membro.id);
                $('#inputCpf').val(membro.cpf);

                // Preenche os inputs de texto e selects por seus respectivos atributos 'name'
                $('input[name="nome"]').val(membro.nome);
                //$('input[name="data_nascimento"]').val(membro.data_nascimento.split(' ')[0]); // Remove o "00:00:00" se houver
                // Captura apenas a data (sem a hora), divide pelo hífen e inverte para o padrão BR
                var dataTratada = membro.data_nascimento.split(' ')[0].split('-').reverse().join('/');

                $('input[name="data_nascimento"]').val(dataTratada);
                $('select[name="genero"]').val(membro.genero);
                $('input[name="email"]').val(membro.email);
                $('input[name="numero_telefone"]').val(membro.numero_telefone);

                // Endereço
                $('input[name="cep"]').val(membro.cep);
                $('input[name="rua"]').val(membro.rua);
                $('input[name="bairro"]').val(membro.bairro);
                $('input[name="cidade"]').val(membro.cidade);
                $('input[name="estado"]').val(membro.estado);
                $('input[name="numero"]').val(membro.numero);
                $('input[name="complemento"]').val(membro.complemento);

                // Selects adicionais
                $('select[name="estado_civil"]').val(membro.estado_civil);
                $('select[name="tem_filhos"]').val(membro.tem_filhos);
                $('select[name="avancai"]').val(membro.avancai);
                carregarCelulasMembro(membro.celula);
            }

            if (e == '2') {
                console.log('erro 2');

            }
        }
    })

}

$(document).ready(function () {
    if (cpf) {
        console.log("JavaScript" + cpf);
        carregaDados();
    }
});


function carregarCelulasMembro(celulaAtual) {

    $.ajax({
        url: '../actions/carregaCelula.php',
        type: 'GET',
        dataType: 'json',

        success: function(celulas) {

            const select = $('#celula');

            select.empty();

            select.append(
                '<option value="">Selecione a célula</option>'
            );

            celulas.forEach(function(celula) {

                const selected =
                    String(celula.id) === String(celulaAtual)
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

            $('#celula').html(
                '<option value="">Erro ao carregar células</option>'
            );
        }
    });
}