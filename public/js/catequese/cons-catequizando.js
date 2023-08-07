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

    function alterarEndereco(){
        event.preventDefault();

        $.ajax({
            type: "POST",
            url:$('#alterEnderecoForm').attr('action'),
            data:$("#alterEnderecoForm").serialize(),
            dataType:'JSON',
            success:()=>{
                alert("Endereço atualizado com sucesso")
            }
        })
    }

    function alterarResponsavel(){
        event.preventDefault();

        $.ajax({
            type:"POST",
            url:$("#alterResposavelForm").attr('action'),
            data:$("#alterResposavelForm").serialize(),
            dataType:"JSON",
            success:()=>{
                alert('Responsável atualizado com sucesso');
            }
        })

    }

    function alteraContato(){
        event.preventDefault();

        $.ajax({
            type:'POST',
            url:$("#alteraContatoForm").attr('action'),
            data:$('#alteraContatoForm').serialize(),
            dataType:'JSON',
            success:()=>{
                alert("Contato atualizado com sucesso")
            }
        })
    }


    // Eventos

    $('#dadosForm').submit(()=>alterarDados())

    $('#alterResposavelForm').submit(()=>alterarResponsavel())

    $('#alterEnderecoForm').submit(()=>alterarEndereco())

    $('#alteraContatoForm').submit(()=>alteraContato())

    $("#nascimentoTxt").keypress((event)=>{
        var keycode = (event.keyCode ? event.keyCode : event.which);
        if(keycode == '13'){
            alterarFaltas()
        }
    });
})


