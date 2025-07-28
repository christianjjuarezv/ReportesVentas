<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rules\Numeric;    
use Livewire\WithPagination;
use Livewire\WithoutUrlPagination;
class RepoBalanceg extends Component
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
        $this->tabla = strtolower('balanceg');
        $this->regs=0;
    }

    public function updatedSearch()
    {
        $this->resetPage(); // ← Esto hace que siempre empieces desde la página 1 al escribir
    }
    public function tablaactivoc()
    {
        return DB::table($this->tabla)
                ->where('periodo','=',$this->anio)
                ->where('mes','like','%'.$this->mes.'%')
                ->where('empresa','like','%'.$this->empresa.'%')
                ->where('grupo','like','%'.'ACTIVO'.'%')
                ->where('tipo','like','%'.'ACTIVO CIRCULANTE'.'%')
                ->get();
    }

    public function sumatablaactivoc()
    {
        return DB::table($this->tabla)
        ->selectRaw('
            SUM(CASE WHEN op LIKE "%SUMA%" THEN mes1 ELSE 0 END) - SUM(CASE WHEN op LIKE "%RESTA%" THEN mes1 ELSE 0 END) AS mes1,
            SUM(CASE WHEN op LIKE "%SUMA%" THEN mes2 ELSE 0 END) - SUM(CASE WHEN op LIKE "%RESTA%" THEN mes2 ELSE 0 END) AS mes2,
            SUM(CASE WHEN op LIKE "%SUMA%" THEN porciento ELSE 0 END) - SUM(CASE WHEN op LIKE "%RESTA%" THEN porciento ELSE 0 END) AS porciento
        ')
                ->where('periodo','=',$this->anio)
                ->where('mes','like','%'.$this->mes.'%')
                ->where('empresa','like','%'.$this->empresa.'%')
                ->where('grupo','like','%'.'ACTIVO'.'%')
                ->where('tipo','like','%'.'ACTIVO CIRCULANTE'.'%')
                ->get();
    }
    public function tablaactivonc()
    {
        return DB::table($this->tabla)
                ->where('periodo','=',$this->anio)
                ->where('mes','like','%'.$this->mes.'%')
                ->where('empresa','like','%'.$this->empresa.'%')
                ->where('grupo','like','%'.'ACTIVO'.'%')
                ->where('tipo','like','%'.'ACTIVO NO CIRCULANTE'.'%')
                ->get();
    }

    public function sumatablaactivonc()
    {
        return $resultado = DB::table($this->tabla)
        ->selectRaw('
            SUM(CASE WHEN op LIKE "%SUMA%" THEN mes1 ELSE 0 END) - SUM(CASE WHEN op LIKE "%RESTA%" THEN mes1 ELSE 0 END) AS mes1,
            SUM(CASE WHEN op LIKE "%SUMA%" THEN mes2 ELSE 0 END) - SUM(CASE WHEN op LIKE "%RESTA%" THEN mes2 ELSE 0 END) AS mes2,
            SUM(CASE WHEN op LIKE "%SUMA%" THEN porciento ELSE 0 END) - SUM(CASE WHEN op LIKE "%RESTA%" THEN porciento ELSE 0 END) AS porciento
        ')
        ->where('periodo', $this->anio)
        ->where('mes', 'like', '%' . $this->mes . '%')
        ->where('empresa', 'like', '%' . $this->empresa . '%')
        ->where('grupo', 'like', '%ACTIVO%')
        ->where('tipo', 'like', '%ACTIVO NO CIRCULANTE%')
        ->get();

    }    

    public function tablapasivoacp()
    {
        return DB::table($this->tabla)
                ->where('periodo','=',$this->anio)
                ->where('mes','like','%'.$this->mes.'%')
                ->where('empresa','like','%'.$this->empresa.'%')
                ->where('grupo','like','%'.'PASIVO Y CAPITAL CONTABLE'.'%')
                ->where('tipo','like','%'.'PASIVO A CORTO PLAZO'.'%')
                ->get();
    }

    public function sumatablapasivoacp()
    {
        return $resultado = DB::table($this->tabla)
        ->selectRaw('
            SUM(CASE WHEN op LIKE "%SUMA%" THEN mes1 ELSE 0 END) - SUM(CASE WHEN op LIKE "%RESTA%" THEN mes1 ELSE 0 END) AS mes1,
            SUM(CASE WHEN op LIKE "%SUMA%" THEN mes2 ELSE 0 END) - SUM(CASE WHEN op LIKE "%RESTA%" THEN mes2 ELSE 0 END) AS mes2,
            SUM(CASE WHEN op LIKE "%SUMA%" THEN porciento ELSE 0 END) - SUM(CASE WHEN op LIKE "%RESTA%" THEN porciento ELSE 0 END) AS porciento
        ')
        ->where('periodo', $this->anio)
        ->where('mes', 'like', '%' . $this->mes . '%')
        ->where('empresa', 'like', '%' . $this->empresa . '%')
        ->where('grupo', 'like', '%PASIVO Y CAPITAL CONTABLE%')
        ->where('tipo', 'like', '%PASIVO A CORTO PLAZO%')
        ->get();

    }        

    public function tablacapitalc()
    {
        return DB::table($this->tabla)
                ->where('periodo','=',$this->anio)
                ->where('mes','like','%'.$this->mes.'%')
                ->where('empresa','like','%'.$this->empresa.'%')
                ->where('grupo','like','%'.'PASIVO Y CAPITAL CONTABLE'.'%')
                ->where('tipo','like','%'.'CAPITAL CONTABLE'.'%')
                ->get();
    }

    public function sumatablacapitalc()
    {
        return $resultado = DB::table($this->tabla)
        ->selectRaw('
            SUM(CASE WHEN op LIKE "%SUMA%" THEN mes1 ELSE 0 END) - SUM(CASE WHEN op LIKE "%RESTA%" THEN mes1 ELSE 0 END) AS mes1,
            SUM(CASE WHEN op LIKE "%SUMA%" THEN mes2 ELSE 0 END) - SUM(CASE WHEN op LIKE "%RESTA%" THEN mes2 ELSE 0 END) AS mes2,
            SUM(CASE WHEN op LIKE "%SUMA%" THEN porciento ELSE 0 END) - SUM(CASE WHEN op LIKE "%RESTA%" THEN porciento ELSE 0 END) AS porciento
        ')
        ->where('periodo', $this->anio)
        ->where('mes', 'like', '%' . $this->mes . '%')
        ->where('empresa', 'like', '%' . $this->empresa . '%')
        ->where('grupo', 'like', '%PASIVO Y CAPITAL CONTABLE%')
        ->where('tipo', 'like', '%CAPITAL CONTABLE%')
        ->get();

    }        

    public function mesanterior(){
        switch (strtoupper($this->mes)) {
            case 'ENE':
                $vmesan='DIC';
                break;
            case 'FEB':
                $vmesan= 'ENE';
                break;
            case 'MAR':
                $vmesan= 'FEB';
                break;
            case 'ABR':
                $vmesan= 'MAR';
                break;
            case 'MAY':
                $vmesan= 'ABR';
                break;
            case 'JUN':
                $vmesan= 'MAY';
                break;
            case'JUL':
                $vmesan= 'JUN';
                break;
            case'AGO':
                $vmesan= 'JUL';
                break;
            case'SEP':
                $vmesan= 'AGO';
                break;
            case'OCT':
                $vmesan= 'SEP';
                break;
            case'NOV':
                $vmesan= 'OCT';
                break;
            case'DIC':
                $vmesan= 'NOV';
                break;
        }
    return $vmesan;
    }
    
    public function render()
    {
        $vempresa = DB::table('empresas')
        ->where('siglas', $this->empresa)
        ->first();
        $vanio = $this->anio;
        try {
            $registros=$this->tablaactivoc();
            $sumas=$this->sumatablaactivoc();
            $this->regs= $registros->count();
            $regactivonc=$this->tablaactivonc();
            $sumasactivonc=$this->sumatablaactivonc();
            $regpasivoacp=$this->tablapasivoacp();
            $sumaspasivoacp=$this->sumatablapasivoacp();            
            $regcapitalc=$this->tablacapitalc();
            $sumascapitalc=$this->sumatablacapitalc();           
            $estemes=$this->mes;
            $mesant=$this->mesanterior();
            //dd($this->mes);  
            //dd($mesant);
        } catch (\Exception $e) {
            $registros = collect();
            $sumas            =0;
            $regactivonc=collect();
            $sumasactivonc="";
            $regpasivoacp=collect();
            $sumaspasivoacp="";            
            $regcapitalc=collect();
            $sumascapitalc="";           
            $estemes="";
            $mesant="";            
            logger()->error('Error al consultar tabla: ' . $e->getMessage());
        }
        //dd($sumas);
//            dd($registros);        
        return view('livewire.repo-balanceg', [
            'vempresa' => $vempresa,
            'vanio' => $vanio,
            'tabla' => $this->tabla,
            'registros' => $registros,
            'sumas'=> $sumas,
            'regactivonc'=> $regactivonc,
            'sumasactivonc'=> $sumasactivonc,
            'regpasivoacp'=> $regpasivoacp,
            'sumaspasivoacp'=>$sumaspasivoacp,
            'regcapitalc'=> $regcapitalc,
            'sumascapitalc'=>$sumascapitalc,
            'estemes'=>$estemes,
            'mesant'=> $mesant,
        ]);     
    }
}
