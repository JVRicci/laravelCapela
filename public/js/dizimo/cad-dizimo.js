
$(document).ready(($)=>{
    $('#valorTxt').mask('000.000.000.000.000,00', {reverse: true});

    $("#salvar").on('click', ()=>{
        if($('valorTxt').text()!="" && $('data').text()!="dd/mm/aaaa")
        alert("Dizimo registrado com sucesso!")
    });
    
    $('#search-btn').click(()=>{
        alert('Ok')
        //$('#pesquisa-div').css("display","block")
    });

    
    $('#valorDizTxt').focusout(()=>{
        alert("this")
        valorDiz = $('#valorDizTxt').val();
        $("#valorDizUp").val(valorDiz);
        alert($("#valorDizUp").val())
        $('#valorDizTxt').replaceWith($("<h6 id='valorDizTxt'>R$"+valorDiz+"</h6>"));
    })
       

});     



function esseValor(elem){
    

    var lista = $("#tabela-dizimo tbody")

    $(lista).find("tr").each((index, tr)=>{
        idTd = $(tr).find('td:eq(1)').text()

        if(idTd == elem) {

            valor = $(tr).find('td:eq(3)').text();
            valor = valor.trim()
            valor = valor.slice(2,) ;            
            valor = valor.replace(',','.');

            $(tr).find('td:eq(3)').replaceWith($("<td id='valorDizTd' onclick='esseValor({{$dizimos->id}}')>"+
            "<input type='text' class='form-control form-control-sm ' name='valorTxt' "+ 
            "id='valorDizTxt' value='"+valor+"'></td>"))
            $(tr).find('td:eq(5)').css('visibility','visible');
        }
        

    })

}


        

