$(document).ready(($)=>{

    var registroDiv = document.getElementById("registros-div")
    var pesquisaDiv = document.getElementById("pesquisa-opt-div")
    var catequizDiv = document.getElementById("catequizandos-div")
    var btnPesquisa = document.getElementById("btn-pesquisa-div")


    console.table(catequizandoTable);


    $("#cadatros-btn").click(()=>{
        if(registroDiv.style.display === 'none'){
            registroDiv.style.display = 'block';
            catequizDiv.style.display = 'none'
            btnPesquisa.style.display = 'none'
            pesquisaDiv.style.display = 'none';
            $("#cadatros-btn").text("Pesquisar")
        }
        else{
            registroDiv.style.display = 'none'
            catequizDiv.style.display = 'block'
            btnPesquisa.style.display = 'block'
            pesquisaDiv.style.display = 'block';
            $("#cadatros-btn").text("Cadastrar")
        }
            
    })

})