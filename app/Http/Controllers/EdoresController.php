<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;    
use Illuminate\Support\Facades\DB;
class EdoresController extends Controller
{
    public function index()
    {
        // Suponiendo que tienes una tabla "empresas"
        //$empresas = DB::table('empresas')->orderBy('nombre')->pluck('nombre'); // puedes ajustar el campo
        $empresas = DB::table('empresas')->orderBy('nombre')->get(); // puedes ajustar el campo
        //$empresas = DB::table('empresas')->orderBy('nombre')->pluck('nombre','siglas'); // puedes ajustar el campo
        $años = range(date('Y'), date('Y') - 10);
        $meses = collect(range(1, 12))->map(function ($m) {
            return str_pad($m, 2, '0', STR_PAD_LEFT);
        });

        return view('edores', compact('empresas', 'años', 'meses'));
    }
}
