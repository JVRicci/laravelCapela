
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

    
    var lista = $("#tabela-dizimo tbody")

    
    

});    

//declaração da tabela
var lista = $("#tabela-dizimo tbody")

//função para fazer com que a celula mude para text
function esseValor(elem){

    $(lista).find("tr").each((index, tr)=>{
        idTd = $(tr).find('td:eq(1)').text()

        if(idTd == elem) {

            valor = $(tr).find('td:eq(3)').text();
            //retira espaços
            valor = valor.trim()
            //retira dois carracteres, no caso R$
            valor = valor.slice(2,) ;   
            //substirui , por .         
            valor = valor.replace(',','.');


            //substitui h6 da celula por text
            $(tr).find('td:eq(3)').replaceWith($("<td id='valorDizTd' onclick='esseValor("+idTd+")'>"+
            "<input type='number' class='form-control form-control-sm ' name='valorTxt' onblur='alteraValor("+idTd+")' "+ 
            "id='valorDizTxt' value='"+valor+"'></td>"))
            $(tr).find('td:eq(5)').css('visibility','visible');

            $(tr).find('input[type=number],select').focus()
            
            
        }

    })

}


//função para fazer com que a celula volte ao estado anterior
function alteraValor(elem){
    $(lista).find("tr").each((index, tr)=>{

        idTd = $(tr).find('td:eq(1)').text()
        
        if(idTd == elem) {
        
            valor = $(tr).find('input[type=number],select').val() 
            valor = valor.replace('.',',');
            $("#valorDizUp").val(valor);
            $(tr).find('td:eq(3)').replaceWith($("<td id='valorDizTd' onclick='esseValor("+idTd+")'>"+
            '<h6 id="valorDizTxt">R$'+valor+'</h6></td>'));

        }
        
    })
}



        

