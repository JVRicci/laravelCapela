$(document).ready(()=>{

    $('#encontroRow').click(()=>{
        $("faltasRows").css('display', 'block');
    })

    
})

var listaCateq = $('#turma-tb tbody')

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


            faltaCL = $(tr).find($('td #faltaCTxt'))
            faltaML = $(tr).find($('td #faltaMTxt'))

            faltaCH = $(tr).find($('td #qtdEncTd'))
            faltaMH = $(tr).find($('td #qtdMisTd'))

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

/*


            $('#faltaCTxt').prop('type','number');
            $('#faltaCTxt').val(faltaC);
            $('#qtdEncTd').css('display','none');

            $('#faltaMTxt').prop('type','number');
            $('#faltaMTxt').val(faltaM);
            $('#qtdMisTd').css('display','none');

            $(tr).find('td:eq(5)').css('display','block');
*/
