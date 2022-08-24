$(document).ready(($)=>{

    var registroDiv = document.getElementById("registros-div")

    $("#cadatros-btn").click(()=>{
        if(registroDiv.style.display === 'none'){
            registroDiv.style.display = 'flex'
        }
        else{
            registroDiv.style.display = 'none'
        }
            
    })

    $("#close-btn").click(()=>{
        registroDiv.style.display = 'none'
    })
})