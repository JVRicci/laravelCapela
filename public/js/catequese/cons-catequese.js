$(document).ready(($)=>{

    var registroDiv = document.getElementById("registros-div")
    var pesquisaDiv = document.getElementById("pesquisa-opt-div")
    var catequizDiv = document.getElementById("catequizandos-div")
    var btnPesquisa = document.getElementById("btn-pesquisa-div")


   function pesquisa_sala(){
    event.preventDefault()
    $.ajax({
        url:'/search-salas-catequese',
        type: 'GET',
        data:{
            anoCatequeseCombo : $('anoCatequeseCombo').val()
        },
        success:(data)=>{
            alert(data)
        }
    })
   }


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

    $("#pesquisa-sala-btn").click(()=>pesquisa_sala())

})