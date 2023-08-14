@extends('main')
@section('Title','Cadastrar Dizimista')
@section("content")


<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js" type="text/javascript"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.13/jquery.mask.min.js"></script> 

<link rel="stylesheet" href="style/dizimo/cad-dizimista.css">


<form method="POST" class="form-todo" action="{{ route ('registrar-dizimista')}}" >
@csrf

<div class="container bg-dark text-light p-3 justify-content-end rounded">    

    <h2>Novo Dizimista</h2>

    <div class="container">
        
        <fieldset class="border px-3 pb-2 my-3 rounded">
            <legend>Informações pessoais</legend>

            <div class="row">

                <div class="col-12">
                    <label for="nome-text" class="form-label">Nome do Dizimista</label>
                    <input type="txt" name="nomeTxt" placeholder="Nome" class="form-control form-control-sm"  required>
                </div>

            </div>

            <div class="row">
                
                <div class="col-4">
                    <label for="nascimentoDate" class="form-label">Data de nascimento</label>
                    <input type="date" name="nascimentoDate" placeholder="Data de nascimento" class="form-control form-control-sm"required>
                </div>

                <div class="col-4">
                    <label for="cpfTxt" class="form-label">CPF</label>
                    <input type="txt" name="cpfTxt" id="cpfTxt"
                    placeholder="CPF" maxlength="11" class="form-control form-control-sm" required>
                </div>
        
                <div class="col-4">
                    <label for="estadoCivil" class="form-label">Estado civil</label>
                    <select id="estadoCivil" name="estadoCivil" class="form-control form-control-sm" required>
                        <option value="nulo"></option>
                        <option value="solteiro">Solteiro</option>
                        <option value="casado">Casado</option>
                        <option value="divorciado">Divorciado</option>
                        <option value="amasiado">Amasiado</option>
                    </select>
                </div>

            </div>

            <div class="div-casamento" >
                <div class="row" >

                    <div class="col-12">
                        <label for="conjugeTxt" class="form-label">Conjuge</label>
                        <input type="txt" name="conjugeTxt" id="conjugeTxt" class="form-control form-control-sm" placeholder="Conjuge">
                    </div>

                    <div class="col-6">
                        <label for="tipoCasamento" class="form-label">Tipo de casamento</label>
                        <select name="tipoCasamento" id="tipoCasamento" class="form-control form-control-sm">
                            <option value="nenhum">Nenhum</option>
                            <option value="igreja">Igreja</option>
                            <option value="civil">Civil</option>
                            <option value="ambos">Ambos</option>
                        </select>
                    </div>

                    <div class="col-6">
                        <label for="conjugeDate" class="form-label">Data de Nascimento</label>
                        <input type="date" name="conjugeDate" id="conjugeDate" placeholder="Nascimento" class="form-control form-control-sm">
                    </div>

                </div>
            </div>

        </fieldset>

        <fieldset class="border px-3 pb-2 my-3 rounded">
            <legend>Endereço</legend>
            <div class="row">
                
                <div class="col-4">
                    <label for="cepTxt" class="form-label">CEP</label>
                    <input type="text" name="cepTxt"  id="cepTxt" 
                    class="form-control form-control-sm" placeholder="CEP" required>
                </div>

                <div class="col-6">
                    <label for="enderecoTxt" class="form-label">Endereço</label>
                    <input type="text" name="enderecoTxt" class="form-control form-control-sm" id="logradouro" placeholder="Endereço" required>
                </div>


                <div class="col-2">
                    <label for="numeroTxt" class="form-label">Número</label>
                    <input type="txt" name="numeroTxt" class="form-control form-control-sm" required>
                </div>

            </div>

            <div class="row">

                <div class="col-6">
                    <label for="cidadeTxt" class="form-label">Cidade</label>
                    <input type="text" name="cidadeTxt" class="form-control form-control-sm" id="cidade" placeholder="Cidade" required>
                </div>        

                <div class="col-4">
                    <label for="bairroTxt" class="form-label">Bairro</label>
                    <input type="text" name="bairroTxt" class="form-control form-control-sm" id="bairro" placeholder="Bairro" required>
                </div>

                <div class="col-2">
                    <label for="ufTxt" class="form-label">UF</label>
                    <input type="text" name="ufTxt" class="form-control form-control-sm" id='uf' placeholder="UF" required>
                </div>

            </div>
        </fieldset>

        <fieldset class="border px-3 pb-2 my-3 rounded">
            <legend>Contato</legend>
            <div class="row">
                
                <div class="col-6">
                    <label for="telefoneTxt" class="form-label">Telefone</label>
                    <input type="text" name="telefoneTxt" id="telefoneTxt"
                    class="form-control form-control-sm" placeholder="Número" required>
                </div>
                <div class="col-6">
                    <label for="celularTxt" class="form-label">Celular</label>
                    <input type="text" name="celularTxt"  id="celularTxt" 
                    class="form-control form-control-sm" placeholder="Número" required>
                </div>
            </div>

            <div class="row">
                <div class="col-6">
                    <label for="emailTxt" class="form-label">Email</label>
                    <input type="email" name="emailTxt" class="form-control form-control-sm" placeholder="Email" required>
                </div>
            </div>

        </fieldset>
    </div>

    <input name="cadastrar" type="submit" value="Cadastrar"  class="btn btn-secondary" id="cadastrar-btn"/>

</div>

</form>

<script  src="js/dizimo/cad-dizimista-scr.js">

var estado = document.querySelector("#estado-civil");

carregaDiv();
</script>

<script  src="js/cadastro-masks.js"></script>



@endsection