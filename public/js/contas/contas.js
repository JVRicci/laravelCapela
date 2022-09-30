$(document).ready(($)=>{

    //variaveis
    var periodoDiv = $("#periodo-div");
    var vencimentoDate = $("#vencimentoDate");
    var estado = $("#estadoCombo");
    var pagamentoDate = $("#pagamentoDate")

    var pagamentoDiv = $("#pagamento-div");

    
    var linhas = $('#tabela-contas tbody').text();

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


    

})

function alterarDados(linha){

    

    var row = $(linha).closest('tr')

    var id = row.find('td:eq(1)').text();
    var descricao = row.find('td:eq(2)').text();
    var valor = row.find('td:eq(3)').text();
    var categoria = row.find('td:eq(4)').text();
    var fornecedor = row.find('td:eq(5)').text();
    var vencimento = row.find('td:eq(6)').text();
    var pagamento = row.find('td:eq(7)').text(); 
    var responsavel = row.find('td:eq(8)').text(); 
    var estado = row.find('td:eq(9)').text(); 
    var pagamentoForma = row.find('td:eq(10)').text(); 

    vencimento.replace()

    $('#idAltera').val(id)
    $('#descAlterTxt').val(descricao);
    $('#valAlterTxt').val(valor);
    $("#categAlterCombo").val(categoria);
    $("#fonecAlterTxt").val(fornecedor);
    $('#vencAlterDate').val(vencimento);

    $("#responsAlterCombo").val(responsavel);
    $("#estAlterCombo").val(estado);
    $("#pagFormAltCombo").val(pagamentoForma);

    
    

}

function idDeleta(id){
    
    $('#iddel').val(id);
}