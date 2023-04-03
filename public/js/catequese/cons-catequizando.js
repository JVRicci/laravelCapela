$(document).ready(($)=>{

    // Declarações

    
    var dadosTable = $('#dadosTable')
    var dadosForm = $('#dadosTable form')
    var enderecoForm = $('#enderecoForm')

    
    //API

    function alterarDados(){
        event.preventDefault();

        $.ajax({
            type: "POST",
            url: $('#dadosForm').attr('action'),
            data: $("#dadosForm").serialize(),
            dataType: 'JSON',
            success: () => {

                var nascimentoDate = $('#nascimentoTxt');

                let nascConvert = new Date (nascimentoDate.val());

                alert('Dados alterados com sucesso');

            }
        })
    }


    
    $('#alterarEnderecoImg').click(()=>alterarEndereco())

    $('#dadosForm').submit(()=>alterarDados())

    $("#nascimentoTxt").keypress(function(event){
        var keycode = (event.keyCode ? event.keyCode : event.which);
        if(keycode == '13'){
            alterarFaltas()
        }
    });
})