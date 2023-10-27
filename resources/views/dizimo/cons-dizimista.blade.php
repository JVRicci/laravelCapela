@extends('main')
@section('Title', 'Consultar Dizimista')
@section('content')

    <div class="container-fluid bg-dark">
        <div class="bg-dark p-4 rounded">
                <input type="text" class="form-control text-center" id="pesquisaTxt" name="pesquisaTxt"
                    placeholder="Pesquisar Doador" autocomplete="false">
        </div>

        <div class="table-responsive text-nowrap rounded" id="dizimoTable" style="display: none">
            <table class="table table-dark rounded" id="dizimistas">
                <thead class="thead">
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Nome</th>
                        <th scope="col">Endereço</th>
                        <th scope="col">Bairro</th>
                        <th scope="col">Telefone</th>
                    </tr>
                </thead>
                <tbody>

                </tbody>
            </table>
            <p id="loader">Carregando...</p>
        </div>

    </div>

    <!-- Imports de scripts -->

    </div>

    <script src="js/dizimo/pesq-dizimista.js"></script>
@endsection

@push('head')
    <link rel='stylesheet' href='style\dizimo\dizimo.css'>
    <link rel='stylesheet' href='style\pesquisa.css'>
    <link rel='stylesheet' href='style\table-style.css'>

@endpush
