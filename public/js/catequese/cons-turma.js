$(document).ready(()=>{

    $('#encontroRow').click(()=>{
        $("faltasRows").css('display', 'block');
    })

})

function removerCatequizando(id){
    $("#idRemover").val(id);
}


function removerEncontro(id){

    $("#idRemoverEncontro").val(id);
}
