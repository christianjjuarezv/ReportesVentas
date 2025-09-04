<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rules\Numeric;    
use Livewire\WithPagination;
use Livewire\WithoutUrlPagination;

class RepoEdores extends Component
{
    use WithPagination, WithoutUrlPagination;
    public string $empresa;
    public string $mes;
    public string $anio;
    public string $tabla;
    public string $search = '';

    public int $regs;

    public function mount($empresa, $mes, $anio)
    {
        $this->empresa = $empresa;
        $this->mes = $mes;
        $this->anio = $anio;
        $this->tabla = strtolower('edores');
        $this->regs=0;
    }

    public function updatedSearch()
    {
        $this->resetPage(); // ← Esto hace que siempre empieces desde la página 1 al escribir
    }
    public function tablaingresos()
    {
        return DB::table($this->tabla)
                ->where('periodo','=',$this->anio)
                ->where('mes','like','%'.$this->mes.'%')
                ->where('empresa','like','%'.$this->empresa.'%')
                ->where('grupo','like','%'.'UTILIDAD BRUTA'.'%')
                ->where('tipo','like','%'.'INGRESOS'.'%')
                ->get();
    }

    public function sumatablaingresos()
    {
        return DB::table($this->tabla)
        ->selectRaw('
            SUM(CASE WHEN op LIKE "%SUMA%" THEN estemes ELSE 0 END) - SUM(CASE WHEN op LIKE "%RESTA%" THEN estemes ELSE 0 END) AS estemes,
            SUM(CASE WHEN op LIKE "%SUMA%" THEN pventas ELSE 0 END) - SUM(CASE WHEN op LIKE "%RESTA%" THEN pventas ELSE 0 END) AS pventas,
            SUM(CASE WHEN op LIKE "%SUMA%" THEN acummes ELSE 0 END) - SUM(CASE WHEN op LIKE "%RESTA%" THEN acummes ELSE 0 END) AS acummes,
            SUM(CASE WHEN op LIKE "%SUMA%" THEN pacummes ELSE 0 END) - SUM(CASE WHEN op LIKE "%RESTA%" THEN pacummes ELSE 0 END) AS pacummes
        ')
                ->where('periodo','=',$this->anio)
                ->where('mes','like','%'.$this->mes.'%')
                ->where('empresa','like','%'.$this->empresa.'%')
                ->where('grupo','like','%'.'UTILIDAD BRUTA'.'%')
                ->where('tipo','like','%'.'INGRESOS'.'%')
                ->get();
    }
    public function tablacostos()
    {
        return DB::table($this->tabla)
                ->where('periodo','=',$this->anio)
                ->where('mes','like','%'.$this->mes.'%')
                ->where('empresa','like','%'.$this->empresa.'%')
                ->where('grupo','like','%'.'UTILIDAD BRUTA'.'%')
                ->where('tipo','like','%'.'COSTOS'.'%')
                ->get();
    }

    public function sumatablacostos()
    {
        return $resultado = DB::table($this->tabla)
        ->selectRaw('
            SUM(CASE WHEN op LIKE "%SUMA%" THEN estemes ELSE 0 END) - SUM(CASE WHEN op LIKE "%RESTA%" THEN estemes ELSE 0 END) AS estemes,
            SUM(CASE WHEN op LIKE "%SUMA%" THEN pventas ELSE 0 END) - SUM(CASE WHEN op LIKE "%RESTA%" THEN pventas ELSE 0 END) AS pventas,
            SUM(CASE WHEN op LIKE "%SUMA%" THEN acummes ELSE 0 END) - SUM(CASE WHEN op LIKE "%RESTA%" THEN acummes ELSE 0 END) AS acummes,
            SUM(CASE WHEN op LIKE "%SUMA%" THEN pacummes ELSE 0 END) - SUM(CASE WHEN op LIKE "%RESTA%" THEN pacummes ELSE 0 END) AS pacummes
        ')
        ->where('periodo', $this->anio)
        ->where('mes', 'like', '%' . $this->mes . '%')
        ->where('empresa', 'like', '%' . $this->empresa . '%')
        ->where('grupo', 'like', '%UTILIDAD BRUTA%')
        ->where('tipo', 'like', '%COSTOS%')
        ->get();

    }    

    public function tablagastos()
    {
        return DB::table($this->tabla)
                ->where('periodo','=',$this->anio)
                ->where('mes','like','%'.$this->mes.'%')
                ->where('empresa','like','%'.$this->empresa.'%')
                ->where('grupo','like','%'.'UTILIDAD DE OPERACION'.'%')
                ->where('tipo','like','%'.'GASTOS GENERALES'.'%')
                ->get();
    }

    public function sumatablagastos()
    {
        return $resultado = DB::table($this->tabla)
        ->selectRaw('
            SUM(CASE WHEN op LIKE "%SUMA%" THEN estemes ELSE 0 END) - SUM(CASE WHEN op LIKE "%RESTA%" THEN estemes ELSE 0 END) AS estemes,
            SUM(CASE WHEN op LIKE "%SUMA%" THEN pventas ELSE 0 END) - SUM(CASE WHEN op LIKE "%RESTA%" THEN pventas ELSE 0 END) AS pventas,
            SUM(CASE WHEN op LIKE "%SUMA%" THEN acummes ELSE 0 END) - SUM(CASE WHEN op LIKE "%RESTA%" THEN acummes ELSE 0 END) AS acummes,
            SUM(CASE WHEN op LIKE "%SUMA%" THEN pacummes ELSE 0 END) - SUM(CASE WHEN op LIKE "%RESTA%" THEN pacummes ELSE 0 END) AS pacummes
        ')
        ->where('periodo', $this->anio)
        ->where('mes', 'like', '%' . $this->mes . '%')
        ->where('empresa', 'like', '%' . $this->empresa . '%')
        ->where('grupo', 'like', '%UTILIDAD DE OPERACION%')
        ->where('tipo', 'like', '%GASTOS GENERALES%')
        ->get();

    }        

    public function tablaotros()
    {
        return DB::table($this->tabla)
                ->where('periodo','=',$this->anio)
                ->where('mes','like','%'.$this->mes.'%')
                ->where('empresa','like','%'.$this->empresa.'%')
                ->where('grupo','like','%'.'UTILIDAD NETA'.'%')
                ->where('tipo','like','%'.'OTROS INGRESOS Y GASTOS'.'%')
                ->get();
    }

    public function sumatablaotros()
    {
        return $resultado = DB::table($this->tabla)
        ->selectRaw('
            SUM(CASE WHEN op LIKE "%SUMA%" THEN estemes ELSE 0 END) - SUM(CASE WHEN op LIKE "%RESTA%" THEN estemes ELSE 0 END) AS estemes,
            SUM(CASE WHEN op LIKE "%SUMA%" THEN pventas ELSE 0 END) - SUM(CASE WHEN op LIKE "%RESTA%" THEN pventas ELSE 0 END) AS pventas,
            SUM(CASE WHEN op LIKE "%SUMA%" THEN acummes ELSE 0 END) - SUM(CASE WHEN op LIKE "%RESTA%" THEN acummes ELSE 0 END) AS acummes,
            SUM(CASE WHEN op LIKE "%SUMA%" THEN pacummes ELSE 0 END) - SUM(CASE WHEN op LIKE "%RESTA%" THEN pacummes ELSE 0 END) AS pacummes
        ')
        ->where('periodo', $this->anio)
        ->where('mes', 'like', '%' . $this->mes . '%')
        ->where('empresa', 'like', '%' . $this->empresa . '%')
        ->where('grupo', 'like', '%UTILIDAD NETA%')
        ->where('tipo', 'like', '%OTROS INGRESOS Y GASTOS%')
        ->get();

    }        

    public function tablaimpuestos()
    {
        return DB::table($this->tabla)
                ->where('periodo','=',$this->anio)
                ->where('mes','like','%'.$this->mes.'%')
                ->where('empresa','like','%'.$this->empresa.'%')
                ->where('grupo','like','%'.'UTILIDAD NETA'.'%')
                ->where('tipo','like','%'.'IMPUESTOS'.'%')
                ->get();
    }

    public function sumatablaimpuestos()
    {
        return $resultado = DB::table($this->tabla)
        ->selectRaw('
            SUM(CASE WHEN op LIKE "%SUMA%" THEN estemes ELSE 0 END) - SUM(CASE WHEN op LIKE "%RESTA%" THEN estemes ELSE 0 END) AS estemes,
            SUM(CASE WHEN op LIKE "%SUMA%" THEN pventas ELSE 0 END) - SUM(CASE WHEN op LIKE "%RESTA%" THEN pventas ELSE 0 END) AS pventas,
            SUM(CASE WHEN op LIKE "%SUMA%" THEN acummes ELSE 0 END) - SUM(CASE WHEN op LIKE "%RESTA%" THEN acummes ELSE 0 END) AS acummes,
            SUM(CASE WHEN op LIKE "%SUMA%" THEN pacummes ELSE 0 END) - SUM(CASE WHEN op LIKE "%RESTA%" THEN pacummes ELSE 0 END) AS pacummes
        ')
        ->where('periodo', $this->anio)
        ->where('mes', 'like', '%' . $this->mes . '%')
        ->where('empresa', 'like', '%' . $this->empresa . '%')
        ->where('grupo', 'like', '%UTILIDAD NETA%')
        ->where('tipo', 'like', '%IMPUESTOS%')
        ->get();

    }        

    public function render()
    {
        $vempresa = DB::table('empresas')
        ->where('siglas', $this->empresa)
        ->first();
        $vanio = $this->anio;
        try {
            $registros=$this->tablaingresos();
            $sumas=$this->sumatablaingresos();
            $this->regs= $registros->count();
            $regcostos=$this->tablacostos();
            $sumascostos=$this->sumatablacostos();
            $reggastos=$this->tablagastos();
            $sumasgastos=$this->sumatablagastos();            
            $regotros=$this->tablaotros();
            $sumasotros=$this->sumatablaotros();                        
            $regimpuestos=$this->tablaimpuestos();
            $sumasimpuestos=$this->sumatablaimpuestos();      
            $estemes=$this->mes;                              
        } catch (\Exception $e) {
            $registros = collect();
            $sumas            =0;
            $estemes=$this->mes;
            logger()->error('Error al consultar tabla: ' . $e->getMessage());
        }
        //dd($sumas);
        return view('livewire.repo-edores', [
            'vempresa' => $vempresa,
            'vanio' => $vanio,
            'tabla' => $this->tabla,
            'registros' => $registros,
            'sumas'=> $sumas,
            'regcostos'=> $regcostos,
            'sumascostos'=> $sumascostos,
            'reggastos'=> $reggastos,
            'sumasgastos'=>$sumasgastos,
            'regotros'=> $regotros,
            'sumasotros'=>$sumasotros,
            'regimpuestos'=> $regimpuestos,
            'sumasimpuestos'=> $sumasimpuestos,
            'estemes'=> $estemes,
        ]);
    }
}
