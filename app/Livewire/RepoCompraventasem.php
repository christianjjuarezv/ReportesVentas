<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rules\Numeric;
use PhpParser\Node\Expr\FuncCall;
class RepoCompraventasem extends Component
{

    public string $mes;
    public string $anio;
    public string $tabla;
    public string $vfinicial;

    public int $vmesv;
    public string $semanasel;
    public function mount($mes, $anio)
    {
        $this->mes = $mes;
        $this->anio = $anio;
        $this->tabla = strtolower('compraventa');
        $this->vfinicial = '';
        $this->vmesv=0;
        $this->semanasel='';
    }

public function mesventas(){
        switch (strtoupper($this->mes)) {
            case 'ENE':
                $vmes=1;
                break;
            case 'FEB':
                $vmes= 2;
                break;
            case 'MAR':
                $vmes= 3;
                break;
            case 'ABR':
                $vmes= 4;
                break;
            case 'MAY':
                $vmes= 5;
                break;
            case 'JUN':
                $vmes= 6;
                break;
            case'JUL':
                $vmes= 7;
                break;
            case'AGO':
                $vmes= 8;
                break;
            case'SEP':
                $vmes= 9;
                break;
            case'OCT':
                $vmes= 10;
                break;
            case'NOV':
                $vmes= 11;
                break;
            case'DIC':
                $vmes= 12;
                break;
        }
    return $vmes;
    }

    public function semanasreportes()
    {
        $this->vmesv=$this->mesventas();
        DB::statement("SET SESSION sql_mode=(SELECT REPLACE(@@sql_mode,'ONLY_FULL_GROUP_BY',''));");        
     return DB::table($this->tabla)
                ->where(function($q){
                        $q->whereMonth('fecisem', '=', $this->vmesv)
                          ->whereYear('fecisem', '=', $this->anio);
                    })
                ->orwhere(function($r){
                        $r->whereMonth('fecfsem', '=', $this->vmesv)
                          ->whereYear('fecfsem', '=', $this->anio);
                    })
                ->groupBy('fecfsem')
                ->get();
    }
    public function tablaventassem($fechasel)
    {
     return DB::table($this->tabla)
                ->where('fecfsem','=',$fechasel)
                ->get();
    }        
    public function render()
    {
        $semanas=$this->semanasreportes();
        if (trim($this->semanasel) === '') {
            $ventassem=$this->tablaventassem('');
        }else{
            $ventassem=$this->tablaventassem($this->semanasel);  

        }
        return view('livewire.repo-compraventasem', [
            'semanas' => $semanas,
            'estemes' => $this->mes,
            'vanio' => $this->anio,
            'ventassem' => $ventassem,
        ]);
    }
}
