<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\catequizandos;

class catequizandoController extends Controller
{
    function updateDados(request $request){

        $id  =$request->id;
        $nascimento  =$request->nascimentoTxt;

        catequizandos::where('id',$id)->update(['nascimento'=>$nascimento]);

        return response()->json($request->id);
    }
}
