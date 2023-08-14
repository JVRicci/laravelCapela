'use strict'

//Declaração de Variaveis
//Url da API de cep
const urlApiCep = "http://viacep.com.br/ws/"
//Variaveis dos elementos html
const cepTxt = document.getElementById('cepTxt')
const estado = document.getElementById('estadoCivil');
const divCasa = document.getElementsByClassName("div-casamento")[0];

const logradouro = document.getElementById("logradouro")
const bairro = document.getElementById("bairro")
const cidade = document.getElementById("cidade")
const uf = document.getElementById("uf")


class srcCadastraDizimista{

    carregaDiv(){
    
        estado.addEventListener('change', ()=>{
            if(estado.value=="nulo" || estado.value=='solteiro'){
    
                divCasa.style.display = "none";
                conjugeTxt.value = "Nenhum";
                tipoCasamento.value="Nenhum"
                
            }
            else{
                divCasa.style.display = "inline";
            }
        },false);
    
    }
    
    async carregaCep(cep){
        
        cep = cep.replace('-','')

        try{
            let response = await fetch(urlApiCep+cep+'/json/')
            const endereco = await response.json()

            logradouro.value = endereco.logradouro
            bairro.value = endereco.bairro
            cidade.value = endereco.localidade
            uf.value = endereco.uf

        }
        catch(error){
            alert('Endereço não encontrado')
            logradouro.value = ""
            bairro.value = ""
            cidade.value = ""
            uf.value = ""
        }
    }

}



//Implementação das funções
const srcObj = new srcCadastraDizimista()

srcObj.carregaDiv()

cepTxt.addEventListener('change',()=>{
    let cep = cepTxt.value
    srcObj.carregaCep(cep)
})
