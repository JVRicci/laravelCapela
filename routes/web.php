<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\dizimosController;
use App\Http\Controllers\doacoesController;
use App\Http\Controllers\contasController;
use Inertia\Inertia;

Route::get("/teste-inertia", fn () => Inertia::render('TesteInertia', [
    'mensagem' => 'Inertia + React + TypeScript funcionando!',
]));



Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified'
    ])->group(function () {


        Route::GET('/dashboard', 'inicioController@index')->name('dashboard');
        Route::GET('/cad-dizimista','dizimoController@index');

        Route::GET('/doacoes','doacoesController@search');
        Route::GET('/doacoesSearch','doacoesController@search_doacao');

        Route::prefix('/cons-catequese')->group(function(){
            route::GET('/','catequeseController@index');
            Route::GET('/search-salas-catequese','catequeseController@search_catequizandos');
            Route::GET('/search-catequizandos/','catequeseController@search_cons_catequizando');
            Route::DELETE('/deleteTurma','catequeseController@excludeTurma')->name('deleteTurma');
        });


        Route::prefix('/cons-turma')->group(function(){
            Route::GET('/id={id}','catequeseController@cons_turma');
            Route::GET('/searchCatequizandoDaTurma/id={id}','catequeseController@search_catequizando_turma')->name('cons-catequizando-reg');
            Route::GET('/faltasDoEncontro/{id}', "catequeseController@listaFaltasNoEncontro");
            Route::GET('/listaEncontros/{id}', "catequeseController@searchEncontros");
        });

        Route::prefix('/catequizando')->group(function(){
            Route::POST('/atualizaDados/{id}','catequizandoController@updateDados')->name('updateDados');
            Route::POST('/atualizaEndereco/{id}', 'catequizandoController@updateEndereco')->name('updateEnderecoCatequizando');
            Route::POST('/atualizaResponsavel/{id}', 'catequizandoController@updateResposavel')->name('updateResponsavelCatequizando');
            Route::POST('/atualizaContato', 'catequizandoController@updateContato')->name('updateContatoCatequizando');
        });

        Route::prefix('/cons-dizimista')->group(function(){

            Route::GET('/','dizimoController@search');    
            Route::GET('/{search}','dizimoController@GET_dizimistas');

        });

        Route::GET('/cons-eventos','eventosController@index');

        Route::GET('/cons-catequizando/id={id}','catequeseController@cons_catequizando');


        Route::GET('/atualiza-dizimista/id={id}','dizimoController@atualiza_dizimista');

        Route::DELETE('/removerCateqTurma','catequeseController@removerCateqTurma')->name('removeCatequizando');

        Route::POST('/cons-dizimista', 'dizimoController@store')->name('registrar-dizimista');

        Route::POST('/cons-dizimos','dizimoController@store_dizimos')->name('registrar-dizimos');
        Route::GET('/cons-dizimos/id={id}','dizimoController@search_dizimista');
        Route::POST('/cons-dizimos/id={id}','dizimoController@search_data_dizimo')->name('cons-data-dizimo');

        Route::POST('/cad-doador', 'doacoesController@store_doador')->name('registrar-doador');
        Route::POST('/cad-doacao','doacoesController@store_doacao')->name('registrar-doacao');
        Route::POST('/cad-conta', 'contasController@store_conta')->name('registrar-conta');
        Route::POST('/cad-catequisando','catequeseController@cad_catequizando')->name('registrar-catequizando');
        Route::POST('/cad-catequista','catequeseController@cad_catequista')->name('registrar-catequista');
        Route::POST('/cad-turmas','catequeseController@cad_turma')->name('registrar-turma');
        Route::POST('/cad-eventos', 'eventosController@cad_eventos')->name('registrar-eventos');
        Route::POST('/cad-cat-turma','catequeseController@cad_catequizando_turma')->name('registrar-cat-turma');
        Route::POST('/cad-encontro','catequeseController@cad_encontro')->name('registrar-encontro');

        Route::POST('/update-dizimo','dizimoController@update_dizimo');


        Route::GET('/cons-contas', 'contasController@search');
        Route::POST('/atualizarConta','contasController@update_conta')->name('atualizarContas');

        Route::POST('/delete-dizimo','dizimoController@delete_dizimo');
        Route::POST('/delete-conta','contasController@delete_conta');
        Route::POST('/delete-doacao','doacoesController@delete_doacao');
        Route::DELETE('/excluirEncontro','catequeseController@delete_encontro');

        Route::POST('/atualiza-doacao','doacoesController@update_doacao');
        Route::POST('/alterar-dizimista/id={id}','dizimoController@update_dizimista');

        // Route::group(array('before' => 'auth.basic'), function() {

        //         Route::post('{user}', 'UserController@update');

        //     });
        Route::POST('/alterar-falta/{id}','catequeseController@altera_falta');



        Route::GET('/', function () {  return redirect('/login');});

        Route::GET('/registrar', function(){
            return view('auth/register');
        });


});
