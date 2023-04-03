<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\endereco;
use Illuminate\Http\Request;

class utilsController extends Controller
{
    public function updateEndereco(Request $request){
        $id = $request->id;
        
        return response()->json($id);
    }
}
