@extends('main')
@section('title','Inicio')
@section('content')

    <link rel="stylesheet" href="style/menuInicio.css">
    <div class="container">
        <div class="row">

            <div class="col-4">

                <a href="/cons-catequese">
                    <div class='option'>
                        <div>
                            <div class="div-img">
                            <img src="img/icons8-aula-80.png" alt="">
                            
                            </div>
                            
                        </div>
                        <h3>Catequese</h3>
                    </div>
                </a>

            </div>

            
            <div class="col-4">

                <a href="/cons-dizimista">
                    <div class='option'>
                        <div>
                            <div class="div-img">
                                <img src="img/icons8-dinheiro-80.png" alt="">
                            
                            </div>
                            
                        </div>
                        <h3>Dizimos</h3>
                    </div>
                </a>

            </div>


            <div class="col-4">

                <a href="/doacoes">
                    <div class='option'>
                        
                    <div>
                        <div class="div-img">
                                <img src="img/icons8-bem-estar-96.png" alt="">
                            
                        </div>
                            
                        </div>
                        <h3>Doações</h3>
                    </div>
                </a>

            </div>

        </div>
        <div class="row">

            <div class="col-4">

                <a href="/cons-eventos">
                    <div class='option'>
                        <div>
                            <div class="div-img">
                                    <img src="img/icons8-new-year-calendar-96.png" alt="">
                                
                            </div>
                            
                        </div>
                        <h3>Eventos</h3>
                    </div>
                </a>

            </div>

            
            <div class="col-4">

                <a href="/cons-contas">
                    <div class='option'>
                        <div class="opt-cont">
                            <div class="div-img">
                                <img src="img/contas.png" alt="">
                                    
                            </div>
                            
                        </div>
                        <h3>Contas</h3>
                    </div>
                </a>

            </div>
            <div class="col-4">

            <form action="/logout" method="post">
            @csrf

                <a href="/logout" onclick="event.preventDefault();
                    this.closest('form').submit();">
                    <div class='option'>
                        <div class="opt-cont">
                            <div class="div-img">
                                <img src="img/sair.png" alt="">
                                    
                            </div>
                            
                        </div>
                        <h3>Sair</h3>
                    </div>
                </a>
            </form>

            </div>


        </div>
    </div>

    
@endsection