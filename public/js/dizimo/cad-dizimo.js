    var estadoCivil = $('#estadoCivil')
    var estado = document.getElementById("estadoCivil");
    var divCasa = document.getElementsByClassName("div-casamento")[0];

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

    $('#dados-btn').click(()=>{
        $('#dados-pessoais').css('display','block');
        


        $('#dados-endereco').css('display','none');

        $('#dados-contato').css('display','none');


        
        $('#dados-btn').removeClass('btn-secondary').addClass('btn-primary');
        $('#contato-btn').removeClass('btn-primary').addClass('btn-secondary');
        $('#endereco-btn').removeClass('btn-primary').addClass('btn-secondary');
        
    })

    $('#contato-btn').click(()=>{
        $('#dados-pessoais').css('display','none');
        $('#dados-endereco').css('display','none');
        $('#dados-contato').css('display','table');
        
        $('#dados-btn').removeClass('btn-primary').addClass('btn-secondary');
        $('#contato-btn').removeClass('btn-secondary').addClass('btn-primary');
        $('#endereco-btn').removeClass('btn-primary').addClass('btn-secondary');
    })

    $('#endereco-btn').click(()=>{

        $('#dados-pessoais').css('display','none');
        $('#dados-endereco').css('display','table');
        $('#dados-contato').css('display','none');

        
        $('#dados-btn').removeClass('btn-primary').addClass('btn-secondary');
        $('#contato-btn').removeClass('btn-primary').addClass('btn-secondary');
        $('#endereco-btn').removeClass('btn-secondary').addClass('btn-primary');
    })
    

    $('#dados-up-btn').click(()=>{
        
        $('#up-dado-diz').css('display','block');
        $('#up-end-diz').css('display','none');
        $('#up-cont-diz').css('display','none');

        $('#dados-up-btn').removeClass('btn-secondary').addClass('btn-primary');
        $('#endereco-up-btn').removeClass('btn-primary').addClass('btn-secondary');
        $('#contato-up-btn').removeClass('btn-primary').addClass('btn-secondary');
    })

    

    $('#endereco-up-btn').click(()=>{
        
        $('#up-dado-diz').css('display','none');
        $('#up-end-diz').css('display','block');
        $('#up-cont-diz').css('display','none');

        $('#dados-up-btn').removeClass('btn-primary').addClass('btn-secondary');
        $('#endereco-up-btn').removeClass('btn-secondary').addClass('btn-primary');
        $('#contato-up-btn').removeClass('btn-primary').addClass('btn-secondary');
    })

    $('#contato-up-btn').click(()=>{
        
        $('#up-dado-diz').css('display','none');
        $('#up-end-diz').css('display','none');
        $('#up-cont-diz').css('display','block');
        
        $('#dados-up-btn').removeClass('btn-primary').addClass('btn-secondary');
        $('#endereco-up-btn').removeClass('btn-primary').addClass('btn-secondary');
        $('#contato-up-btn').removeClass('btn-secondary').addClass('btn-primary');
    })

    

    estadoCivil.change(()=>{
            if(estadoCivil.val()=="nulo" || estadoCivil.val()=='solteiro'){
                divCasa.style.display = "none";
                conjugeTxt.value = "Nenhum";
                tipoCasamento.value="Nenhum"
                
            }
            else{
                divCasa.style.display = "inline";
            }
    })


});    

//declaração da tabela
var lista = $("#tabela-dizimo tbody")
var dados = $("#tabela-dados")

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
            $(tr).find('td:eq(5)').css('display','block');

            $(tr).find('input[type=number],select').focus()
            
            $('#tabela-dizimo').addClass('table-sm');
            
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

function setEstadoCivil(){
    $(dados).find('tr:eq(2)').each((index, tr)=>{
        estCivil = $(tr).find('td:eq(1)').text();
        $('#estadoCivil').val(estCivil);
    })

    if(estadoCivil.val()=="nulo" || estadoCivil.val()=='solteiro'){
        divCasa.style.display = "none";
        conjugeTxt.value = "Nenhum";
        tipoCasamento.value="Nenhum"
    }
    else{
        divCasa.style.display = "inline";
    }
}


        

