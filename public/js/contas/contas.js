$(document).ready(($)=>{

    //variaveis
    var periodoDiv = $("#periodo-div");
    var vencimentoDate = $("#vencimentoDate");
    var estado = $("#estadoCombo");
    var pagamentoDiv = $("#pagamento-div");
    var estadoTxt = $("#estadoCombo").val();


    vencimentoDate.keyup((e)=>{
        periodoDiv.css("display","block");
    })

    //Exibe pagamento

    estado.change((e)=>{
        var estadoTxt = $("#estadoCombo").val();
        if(estadoTxt == "Aberta" || estadoTxt =="Vencida"){
            pagamentoDiv.css("display","block");
            $("#pagamentoDate").prop("required",true);
        }
        else if(estadoTxt == "Pago"){
            pagamentoDiv.css("display","none");
            $("#pagamentoDate").prop("required",false);
        }
    })

})