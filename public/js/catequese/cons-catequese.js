$(document).ready(($)=>{

    var registroDiv = document.getElementById("registros-div")
    var pesaquisaDiv = document.getElementById("pesquisa-opt-div")

    $("#cadatros-btn").click(()=>{
        if(registroDiv.style.display === 'none'){
            registroDiv.style.display = 'flex';
            pesaquisaDiv.style.display = 'none';
        }
        else{
            registroDiv.style.display = 'none'
            pesaquisaDiv.style.display = 'flex';
        }
            
    })

    $("#close-btn").click(()=>{
        registroDiv.style.display = 'none'
    })
})