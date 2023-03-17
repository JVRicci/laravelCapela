$(document).ready(($)=>{

    $('#encontroRow').click(()=>{
        $("faltasRows").css('display', 'block');
    })

    function searchCatequizandoQuery(){
        event.preventDefault();
        const route = $('#searchCatequizandoForm').attr('action');
        const dataForm = $('#searchCatequizandoForm').serialize()

        const tableQuery = []
        
        $.ajax({
            type:'GET',
            url: route,
            data: dataForm,
            dataType: 'json',
            success:(data)=>{


                data.forEach((data)=>{
                
                var faltaMissa = data.faltaMissa ?? 0 
                var faltaEncontro = data.faltaEncontro ?? 0 

                tableQuery.push(        
                '<tr class="border-none">'+
                    '<form action="/alterar-falta" id="alterarFaltasForm" method="POST">'+
                        '<td>'+
                            '<input type="hidden" name="idC" value="'+data.id+'" />'+
                            data.id+
                        '</td>'+
                        '<td>'+
                           ' <a href="/cons-catequizando/id='+data.id+'">'+
                           data.nome+
                            '</a>'+
                        '</td>'+
                        '<td >'+
                            '<input type="hidden" name="faltaCTxt" id="faltaCTxt" class="form-control form-control-sm" />'+
                            
                            '<h6 id="qtdEncTd" onClick="qtdFalta('+data.id+')">'+faltaEncontro+'</h6>'+
                        '</td>'+
                        '<td>'+
                            '<input type="hidden" name="faltaMTxt" id="faltaMTxt" class="form-control form-control-sm">'+
                            '<h6 id="qtdMisTd" onClick="qtdFalta('+data.id+')">'+faltaMissa+'</h6>'+
                        '</td>'+
                       '<td>'+data.ativo+'</td>'+
                        '<td id="alter-td">'+

                        '<button class="btn btn-warning btn-sm" id="alter-cateq-btn" >'+
                        'Atualizar</button>'+
                         '</form>'+
                    '</td>'+
                    
                    '<td>'+
                    '<button class="btn btn-danger btn-sm" id="remov-cateq-btn" onclick="removerCatequizando('+data.id+')"'+
                    'data-toggle="modal" data-target="#remove-catequizando-modal" >Remover</button></td>'+
                    
                '</tr>'
                )})

                $('#turma-tb tbody').html(tableQuery);
                
            }

        })
    }

    function alterarFaltas(){
        event.preventDefault();
        const faltaFormUrl= $('.alterarFaltasForm').attr('action');
        const faltaFormData= $('.alterarFaltasForm').serialize();
        $.ajax({
            type: 'POST',
            url:faltaFormUrl,
            dataType: 'json',
            data: faltaFormData,
            success: (data) => {
               alert('Faltas alteradas com sucesso');
            }
        })
       
        
        
    }

    function registrarEncontro(){
        event.preventDefault();
        
        const encontroFormUrl= $('#registrarEncontroForm').attr('action');
        const encontroFormData= $('#registrarEncontroForm').serialize();

        $.ajax({
            type: 'POST',
            url:encontroFormUrl,
            dataType: 'json',
            data: encontroFormData,
            success: (data) => {
                
            }

        })


       
    }

    $('#catequizandoTxt').on('input',()=>searchCatequizandoQuery())
    $('.alterarFaltasForm').submit(()=>alterarFaltas())
    $('#registrarEncontroForm').submit(()=>registrarEncontro())
    
})

    var listaCateq = $('#turma-tb tbody')
    var catequizandoTbody = $('#turma-tb tbody').text();



    function removerCatequizando(id){
        $("#idRemover").val(id);
    }


    function removerEncontro(id){

        $("#idRemoverEncontro").val(id);
    }

    function qtdFalta(id){

        $(listaCateq).find('tr').each((index,tr)=>{
            idTd = $(tr).find('td:eq(0)').text()
            
            if(idTd == id){

                faltaC = $(tr).find('td:eq(2)').text();
                faltaM = $(tr).find('td:eq(3)').text();

                faltaC=faltaC.trim()
                faltaM=faltaM.trim()

                faltaCL = $(tr).find($('td #faltaCTxt'));
                faltaML = $(tr).find($('td #faltaMTxt'));

                faltaCH = $(tr).find($('td #qtdEncTd'));
                faltaMH = $(tr).find($('td #qtdMisTd'));

                faltaCL.prop('type','number');
                faltaCL.val(faltaC);
                faltaCH.css('display','none');

                faltaML.prop('type','number');
                faltaML.val(faltaM);
                faltaMH.css('display','none');

                $(tr).find('td:eq(5)').css('display','block');
            }

        })
    }


    // nesse momento ainda não funcional
    function listCatequizando( elemento){

    var result = [];
    
    $(catequizandoTbody).find('tr').each((index, tr)=>{
        var nomeAtual = $(tr).find('td:eq(2)').html().toLowerCase();

        if(nomeAtual.indexOf(elemento) != -1){
            result.push('<form action="/alterar-falta" method="post">'+
            '@crsf'+
            "<td>"+[$(tr).find('td:eq(0)').html()]+"</td>"+
            "<td>"+[$(tr).find('td:eq(1)').html()]+"</td>"+
            "<td>"+[$(tr).find('td:eq(2)').html()]+"</td>"+
            "<td>"+[$(tr).find('td:eq(3)').html()]+"</td>"+
            "<td>"+[$(tr).find('td:eq(4)').html()]+"</td>"+
            "<td>"+[$(tr).find('td:eq(5)').html()]+"</td>"+
            "<td>"+[$(tr).find('td:eq(6)').html()]+"</td></tr>"+
            '</form>')
        }
    })

    if(elemento == ""){

        var catequizArray =  result.filter((este,i)=>result.indexOf(este)===i);
        $('#turma-tb tbody').html(catequizandoTbody);
    }
    else{
        $('#turma-tb tbody tr').html("");

    }

}