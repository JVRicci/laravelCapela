//carrega tabela doador
const listaDoa = $('#doador-table tbody');

const listaDoador = $('#doador-table tbody');

var nomes = $('#doador-table tbody').text();

var nomesDoador = $('#doador-table tbody tr td:eq(2)').text();

var tabelaFull= []



$(listaDoador).find('tr').each((index, tr)=>{

    tabelaFull.push('<tr onclick="carregaId('+[$(tr).find('td:eq(1)').html()]
    +')"><td>'+[$(tr).find('td:eq(0)').html()]+"</td>"+
    "<td>"+[$(tr).find('td:eq(1)').html()]+"</td>"+
    "<td>"+[$(tr).find('td:eq(2)').html()]+"</td></tr>")
    

})



function carregaAlterDoa(elemento){
    event.preventDefault();
    
    $('#idDoacaoAlter').val(elemento);
        
    $('#alterDescricaoTxt').val('')

    var tipoDoacao = document.querySelector('#alterTipoSel')
    var destinoDoacao = document.querySelector('#alterDestinoTxt')


    $('#doacao-table tbody').find('tr').each((index,tr)=>{
        var idDoacao = $(tr).find('#idDoacaoHd');
        if($(idDoacao).val() == elemento){

            $('#alterDescricaoTxt').val($(tr).find('td:eq(1)').html())
            //seleciona destino
            for(i=0; i < destinoDoacao.options.length; i++){
                if(destinoDoacao.options[i].value == $(tr).find('td:eq(2)').html()){
                    destinoDoacao.selectedIndex = i
                }
            }
            // Formata td da data para implementar no date
            var dataDoacao = $(tr).find('td:eq(3)').html()
            dia = dataDoacao.slice(0,2)
            mes  = dataDoacao.slice(3,5)
            ano  = dataDoacao.slice(6,)

            let dataFormatada = ano + '-' +  mes + '-' + dia;
            
            $('#alterRecebimentoDate').val(dataFormatada)

            //seleciona tipo de doação no combobox
            for(i=0; i < tipoDoacao.options.length; i++){
                if(tipoDoacao.options[i].value == $(tr).find('td:eq(4)').html()){
                    tipoDoacao.selectedIndex = i
                }
            }

        }
       
    })
    //#alterDescricaoTxt inserir valor aqui

}


//função de pesquisa
function pesquisar(elemento){
    
    var result= []

    $(listaDoador).find('tr').each((index, tr)=>{

        var nomeAtual = $(tr).find('td:eq(2)').html().toLowerCase()


        if(nomeAtual.indexOf(elemento) != -1) {
        
            result.push('<tr onclick="carregaId('+[$(tr).find('td:eq(1)').html()]
            +')"><td>'+[$(tr).find('td:eq(0)').html()]+"</td>"+
            "<td>"+[$(tr).find('td:eq(1)').html()]+"</td>"+
            "<td>"+[$(tr).find('td:eq(2)').html()]+"</td></tr>")}
            //$('#regDoacaoTitle').append(nomeAtual)
            
    })
    
    if(elemento==""){ 
        
        var doadorArray = result.filter((este,i)=>result.indexOf(este)===i)
        $('#doador-table tbody').html(tabelaFull);
        
    }
    else{   
    $('#doador-table tbody tr').html("");
    var doadorArray = result.filter((este,i)=>result.indexOf(este)===i)

    listaDoa.html(doadorArray)
    }
}




//carrega doações

function carregaId(elemento){
    var lista= $('#doacao-table tbody')

    let doacaofull = []
    let doacaoDoador = []
    $('#doacaoBtn').css('display','block')

    $(lista).find("tr").each((index, tr)=>{
        doacaofull.push([[$(tr).find('td:eq(0)').html()],
                        [$(tr).find('td:eq(1)').html()],
                        [$(tr).find('td:eq(2)').html()],
                        [$(tr).find('td:eq(3)').html()],
                        [$(tr).find('td:eq(4)').html()],
                        [$(tr).find('td:eq(5)').html()],
                        [$(tr).find('td:eq(6)').html()]],)
        
       
        if(doacaofull[index][0] == elemento){

            doacaoDoador.push("<tr><td>"+[$(tr).find('td:eq(0)').html()]+"</td>"+
            "<td>"+[$(tr).find('td:eq(1)').html()]+"</td>"+
            "<td>"+[$(tr).find('td:eq(2)').html()]+"</td>"+
            "<td>"+[$(tr).find('td:eq(3)').html()]+"</td>"+
            "<td>"+[$(tr).find('td:eq(4)').html()]+"</td>"+
            "<td>"+[$(tr).find('td:eq(5)').html()]+"</td>"+
            "<td>"+[$(tr).find('td:eq(6)').html()]+"</td></tr>")
        }
     });
    $('#doacao-table tbody tr').css( "display","none");

    
    var doacaoArray = doacaoDoador.filter((este,i)=>doacaoDoador.indexOf(este)===i)
    $('#doacao-table tbody').append(doacaoArray)

    $('#doadorIdTxt').val(elemento)
    $('#doadorNomeTxt').val(elemento)
    $('#doadorSel'+elemento).props('checked',true);
    

    $('#regDoacaoTitle').html("Registrar Doação de: "+elemento)

};

function carregaDel(id){
    $("#id-excluir").val(id);
}


//alterarBtn.click()
