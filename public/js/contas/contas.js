$(document).ready(($)=>{

    //variaveis
    var periodoDiv = $("#periodo-div");
    var vencimentoDate = $("#vencimentoDate");
    var estado = $("#estadoCombo");
    var pagamentoDate = $("#pagamentoDate")

    var pagamentoDiv = $("#pagamento-div");

    vencimentoDate.keyup((e)=>{
        periodoDiv.css("display","block");
    })

    //Exibe pagamento

    estado.change((e)=>{
        var estadoTxt = $("#estadoCombo").val();
        if(estadoTxt == "Aberta" || estadoTxt =="Vencida"){
            pagamentoDiv.css("display","block");
            pagamentoDate.prop("required",true);
        }
        else if(estadoTxt == "Pago"){
            pagamentoDiv.css("display","none");
            pagamentoDate.prop("required",false);
        }
    })


    //carrega dados da conta no modal alterar

    $("#tabela-contas tbody").on("click","#alterarBtn",(e)=>{//

        var nome =$("#tabela-contas tbody").find('tr:eq('+1+')').find('td:eq(2)').html();

        var id = $(this).closest('td').text();
        var descricao = $(nome).find('td:eq(2)').text();
        
        alert(nome);

        //alert($("#tabela-contas tbody").find('tr:eq(0)').find('td:eq(2)').html())

        
    })

})