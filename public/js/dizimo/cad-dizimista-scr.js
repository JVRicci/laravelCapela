

function carregaDiv(){

    var estado = document.getElementById("estadoCivil");
    var divCasa = document.getElementsByClassName("div-casamento")[0];

    estado.addEventListener('change', ()=>{
        if(estado.val()=="nulo" || estado.val()=='solteiro'){
            divCasa.style.display = "none";
            conjugeTxt.value = "Nenhum";
            tipoCasamento.value="Nenhum"
            

        }
        else{
            divCasa.style.display = "inline";
        }
    },false);

}



carregaDiv()
