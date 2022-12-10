$(document).ready(()=>{

    $('#encontroRow').click(()=>{
        $("faltasRows").css('display', 'block');
    })

    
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