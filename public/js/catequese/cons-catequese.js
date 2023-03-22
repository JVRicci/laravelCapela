'use strict'

$(document).ready(($)=>{

    var registroDiv = document.getElementById("registros-div")
    var pesquisaDiv = document.getElementById("pesquisa-opt-div")
    var catequizDiv = document.getElementById("catequizandos-div")
    var btnPesquisa = document.getElementById("btn-pesquisa-div")

    var salasTable = $('#salasTable tbody')
    var catequizandoModalTable = $('#searchCatequizandoModalTable tbody')


    function pesquisaSala(){
        event.preventDefault()
        $.ajax({
            url:'cons-catequese/search-salas-catequese',
            type: 'GET',
            data:{
                anoCatequeseCombo : $('#anoCatequeseCombo').val()
            },
            success:(data)=>{
                const newTableSalas = []

                if(data==null || data.length==0){
                    alert('Nenhum registro encontrado');
                }else{
                    data.forEach((i)=>{
                        newTableSalas.push(
                                '<tr>'+
                                    '<td>'+i.id+'</td>'+
                                    '<td>'+i.diaEncontro+'</td>'+
                                    ' <td>'+i.formacao+'</td>'+
                                    '<td>'+
                                        '<a href="/cons-turma/id='+i.id+'">'+i.nome+''+
                                    ' </a>'+
                                    '</td>'+

                                '</tr>'
                            );
                    })
                    salasTable.html(newTableSalas);
                }
            }
        })
    }

    function pesquisaCatequisandos (){
        event.preventDefault();
        $.ajax({
            url:'cons-catequese/search-catequizandos',
            type: 'GET',
            data:{
                nome : $('#searchCatequizandoModalTxt').val()
            },
            dataType: 'json',
            success: (data)=>{
                const catequizandoTable = []
                console.log($('#searchCatequizandoModalTxt').val(),data)

                data.forEach((i)=>{
                    catequizandoTable.push(
                        '<tr>'+
                            '<td>'+i.id+'</td>'+
                            '<td>'+
                                '<a href="/cons-turma/id='+i.id+'">'+i.nome+''+
                            ' </a>'+
                            '</td>'+
                        ' <td>'+i.responsavel+'</td>'+

                        '</tr>'
                    )
                })

                catequizandoModalTable.html(catequizandoTable)
            }

        })

    }

    $('#storeCatequizandoForm').submit(()=>{
        event.preventDefault();
        const formResponse = $('#storeCatequizandoForm').serialize()
        $.ajax({
            type: "POST",
            url: $('#storeCatequizandoForm').attr('action'),
            data: formResponse,
            dataType: 'JSON',
            success: (data) => {
                alert('Catequizando cadastrado com sucesso');
            }
          });
        
    });

    $('#storeCatequistaForm').submit(()=>{
        event.preventDefault();
        const formResponse = $('#storeCatequistaForm').serialize()
        $.ajax({
            type: "POST",
            url: $('#storeCatequistaForm').attr('action'),
            data: formResponse,
            dataType: 'JSON',
            success: (data) => {
                alert('Catequista cadastrado com sucesso');
            }
          });

    });

    $('#storeTurmaForm').submit(()=>{
        event.preventDefault();
        const formResponse = $('#storeTurmaForm').serialize()
        $.ajax({
            type: "POST",
            url: $('#storeTurmaForm').attr('action'),
            data: formResponse,
            dataType: 'JSON',
            success: (data) => {
                alert('Catequista cadastrado com sucesso'+data);
            }
          });

    });




    $("#anoCatequeseCombo").on('input',()=>pesquisaSala())
    $('#searchCatequizandoModalTxt').on('input',()=>pesquisaCatequisandos())

})