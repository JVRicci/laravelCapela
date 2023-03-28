$(document).ready(($)=>{

    // Declarações

    
    var dadosTable = $('#dadosTable')
    var dadosForm = $('#dadosTable form')

    
    //API

    function alterarFaltas(){
        
        event.preventDefault();
        $.ajax({
            type: "POST",
            url: $(dadosForm).attr('action'),
            data: dadosForm.serialize(),
            dataType: 'JSON',
            success: () => {

                var nascimentoDate = $('#nascimentoTxt');

                let nascConvert = new Date (nascimentoDate.val());

                var dateFormatted = ((nascConvert.getDate() +1 )) + "/" + ((nascConvert.getMonth() + 1)) + "/" + nascConvert.getFullYear()


                nascimentoDate.closest('td').find('b').html(dateFormatted)
                nascimentoDate.attr('type', 'hidden');

                alert('Dados alterados com sucesso');
            }
        })
    }

    function alterarDados(){


        let nascimento = $('#nascimentoTxt');

        nascimento.attr('type','date');
        nascimento.attr('class','form-control form-sm');

    }
    
    $('#alterarDadosImg').click(()=>alterarDados())

    $("#nascimentoTxt").keypress(function(event){
        var keycode = (event.keyCode ? event.keyCode : event.which);
        if(keycode == '13'){
            alterarFaltas()
        }
    });
})