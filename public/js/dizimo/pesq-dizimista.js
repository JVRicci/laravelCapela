const table = document.querySelector('#dizimoTable');
const tbody = document.querySelector('#dizimoTable tbody');
const search_bar = document.querySelector('#pesquisaTxt')
const loader = document.querySelector('#loader')
let url = "/cons-dizimista/"

 const getDizimistas =  () => {
    return query =  fetch(url+search_bar.value)
    .then(res =>  res.json()
    .then (data => data ))
}

async function displayDizimistas (){
    const query = await getDizimistas()
    
    let data = query.map(item=>{
        let {id, nome, endereco, telefone, celular} = item

        return `
                <tr>
                    <td>${id}</td>
                    <td><a href="/cons-dizimos/id=${nome}">${nome}</a></td>
                    <td>${endereco}</td>
                    <td>${telefone}</td>
                    <td>${celular}</td>
                <tr/>
            `
    }).join("")

    table.style.display="block"
    tbody.innerHTML = data
    loader.style.display = "none";
    
}

search_bar. addEventListener('change', ()=>displayDizimistas());



//carrega tabela doador


// const listaDiz = $('#dizimistas tbody ');

// const listaDizimista = $('#dizimistas tbody ');

// var nomes = $('#dizimistas tbody').text();

// var tabelaFull= []



// $(listaDizimista).find('tr').each((index, tr)=>{

//     tabelaFull.push('<tr><td>'+[$(tr).find('td:eq(0)').html()]+"</td>"+
//     "<td>"+[$(tr).find('td:eq(1)').html()]+"</td>"+
//     "<td>"+[$(tr).find('td:eq(2)').html()]+"</td>"+
//     "<td>"+[$(tr).find('td:eq(3)').html()]+"</td>"+
//     "<td>"+[$(tr).find('td:eq(4)').html()]+"</td>"+
//     "<td>"+[$(tr).find('td:eq(5)').html()]+"</td></tr>")

// })

// //função de pesquisa
// function pesquisar(elemento){
    
//     event.preventDefault()    

//     var result= []

//     $(listaDizimista).find('tr').each((index, tr)=>{

//         var nomeAtual = $(tr).find('td:eq(2)').html().toLowerCase()
//         if(nomeAtual.indexOf(elemento) != -1) {
        
//             result.push('<tr><td>'+[$(tr).find('td:eq(0)').html()]+"</td>"+
//             "<td>"+[$(tr).find('td:eq(1)').html()]+"</td>"+
//             "<td>"+[$(tr).find('td:eq(2)').html()]+"</td>"+
//             "<td>"+[$(tr).find('td:eq(3)').html()]+"</td>"+
//             "<td>"+[$(tr).find('td:eq(4)').html()]+"</td>"+
//             "<td>"+[$(tr).find('td:eq(5)').html()]+"</td></tr>")}
//     })
    
//     if(elemento==""){ 
        
//         var dizimistaArray = result.filter((este,i)=>result.indexOf(este)===i)
//         $('#dizimistas tbody').html(tabelaFull);
        
//     }
//     else{   
//         $('#dizimistas tbody tr').html("");
//         var dizimistaArray = result.filter((este,i)=>result.indexOf(este)===i)

//         listaDiz.html(dizimistaArray)
//     }
// }


// $('#salvar').on('click', ()=>{
//     alert("ok")
// })




