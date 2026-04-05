function salvar() {
    console.log("aqui");
    var dados = $("#form-senha").serialize();
    console.log(dados);
    var senha_nova = document.getElementById("senha_nova").value;
    var confirmar_senha = document.getElementById("confirmar_senha").value;
    if (senha_nova  !== confirmar_senha){
    alert("São diferentes");

    }else{
        alert("São iguais");
    }
}