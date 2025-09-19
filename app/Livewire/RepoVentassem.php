<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rules\Numeric;
use PhpParser\Node\Expr\FuncCall;
use Illuminate\Support\Facades\Auth;

class RepoVentassem extends Component
{
    public string $mes;
    public string $anio;
    public string $tabla;
    public string $vfinicial;
    public int $vmesv;
    public string $semanasel;
    public string $obs="";
    public $showModal = false;
    public function mount($mes, $anio)
    {
        $this->mes = $mes;
        $this->anio = $anio;
        $this->tabla = strtolower('ventassem');
        $this->vfinicial = '';
        $this->vmesv=0;
        $this->semanasel='';
    }

    public function obtenerObs()
    {
        return DB::table($this->tabla)
                                ->where('fecisem2', $this->semanasel)
                                ->value('obs'); // Usa 'value' para obtener solo el valor del campo 'obs'
    }

    public function openModal()
    {
        $observacion = $this->obtenerObs();
        // 2. Asigna la observación encontrada a la propiedad $this->obs
        // Si no se encuentra ninguna, $observacion será 'null', lo cual está bien.
        if (is_null($observacion)){
            $this->obs='';
        }else{
            $this->obs = $observacion;
        }
        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->reset('obs');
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
                        $q->whereMonth('fecisem1', '=', $this->vmesv)
                          ->whereYear('fecisem1', '=', $this->anio);
                    })
                ->orwhere(function($r){
                        $r->whereMonth('fecisem2', '=', $this->vmesv)
                          ->whereYear('fecisem2', '=', $this->anio);
                    })
                ->orwhere(function($s){
                        $s->whereMonth('fecfsem1', '=', $this->vmesv)
                           ->whereYear('fecfsem1', '=', $this->anio);
                    })
                ->orwhere(function($t){
                        $t->whereMonth('fecfsem2', '=', $this->vmesv)
                          ->whereYear('fecfsem2', '=', $this->anio);
                    })
                ->groupBy('fecisem1')
                ->get();
    }
    public function tablaventassem($fechasel)
    {
     return DB::table($this->tabla)
                ->where('fecisem2','=',$fechasel)
                ->get();
    }
    public function tablaventassubio($fechasel)
    {
     return DB::table($this->tabla)
                ->select('tienda','subio')
                ->where('fecisem2','=',$fechasel)
                ->where('subio','=','1')
                ->get();
    }
    public function tablaventasbajo($fechasel)
    {
     return DB::table($this->tabla)
                ->select('tienda','subio')
                ->where('fecisem2','=',$fechasel)
                ->where('bajo','=','1')
                ->get();
    }

    public function tablaventascien($fechasel)
    {
     return DB::table($this->tabla)
                ->select('tienda','subio')
                ->where('fecisem2','=',$fechasel)
                ->where('tienda100','=','1')
                ->get();
    }    

    public function actualizaObs()
    {
        // Validar el campo de observaciones (opcional, pero recomendado)
        /* $this->validate([
            'obs' => 'required|string|max:500', 
        ]); */

        // Usar la propiedad enlazada y el valor de la semana seleccionada
        DB::table($this->tabla)
            ->where('fecisem2', $this->semanasel)
            ->update(['obs' => $this->obs]);
            // Ocultar el modal
            $this->showModal = false;

            // Limpiar el campo del formulario (opcional)
            $this->reset('obs');
        
        // Cerrar la modal y/o mostrar una notificación de éxito
        //$this->dispatch('observacionGuardada');
    }

    public function render()
    {
        $semanas=$this->semanasreportes();
        if (trim($this->semanasel) === '') {
            $ventassem=$this->tablaventassem('');
            $ventassemsube=$this->tablaventassubio('');              
            $ventassembaja=$this->tablaventasbajo('');              
            $ventassemcien=$this->tablaventascien('');              
        }else{
            $ventassem=$this->tablaventassem($this->semanasel);  
            $ventassemsube=$this->tablaventassubio($this->semanasel);  
            $ventassembaja=$this->tablaventasbajo($this->semanasel);  
            $ventassemcien=$this->tablaventascien($this->semanasel);                          
        }
        $usuario=Auth::user();
        $vobs=$this->obtenerObs();

        return view('livewire.repo-ventassem', [
            'semanas' => $semanas,
            'estemes' => $this->mes,
            'vanio' => $this->anio,
            'ventassem' => $ventassem,
            'ventassemsube'=>$ventassemsube,
            'ventassembaja'=>$ventassembaja,
            'ventassemcien'=>$ventassemcien,
            'usuario'=>$usuario,
            'vobs'=>$vobs,
        ]);
    }
}
