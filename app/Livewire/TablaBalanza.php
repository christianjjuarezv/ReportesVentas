<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rules\Numeric;    
use Livewire\WithPagination;
use Livewire\WithoutUrlPagination;
class TablaBalanza extends Component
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
        $this->tabla = strtolower($empresa . $anio . 'bala');
        $this->regs=0;
    }

    public function updatedSearch()
    {
        $this->resetPage(); // ← Esto hace que siempre empieces desde la página 1 al escribir
    }
    public function tablacompleta()
    {
        return DB::table($this->tabla)
                ->where(function($q){
                    $q->orwhere('sdo__ini_', '!=', 0)
                    ->orWhere('debe', '!=', 0)
                    ->orWhere('haber', '!=', 0)
                    ->orWhere('sdo__fin_', '!=', 0);
                })->paginate(10);
    }

    public function sumatablacompleta()
    {
        return DB::table($this->tabla)
                ->select(DB::raw('sum(sdo__ini_) as sini, sum(debe) as debe,sum(haber) as haber,sum(sdo__fin_) as sfin'))        
                ->where(function($q){
                    $q->orwhere('sdo__ini_', '!=', 0)
                    ->orWhere('debe', '!=', 0)
                    ->orWhere('haber', '!=', 0)
                    ->orWhere('sdo__fin_', '!=', 0);
                })
                ->where('cuenta','like','%'.'000000'.'%')
                ->where('nivel','=',100000)
                ->get();
    }
    
    public function tablaconfiltro()
    {
        return DB::table($this->tabla)
                    ->where('cuenta', 'like', '%' . $this->search . '%')
                    ->orWhere('nombre', 'like', '%' . $this->search . '%')
                    ->where(function($q){
                                        $q->orwhere('sdo__ini_', '!=', 0)
                                        ->orWhere('debe', '!=', 0)
                                        ->orWhere('haber', '!=', 0)
                                        ->orWhere('sdo__fin_', '!=', 0);
                                        })                    
                    ->paginate(10);
    }

    public function sumatablaconfiltro()
    {
        return DB::table($this->tabla)
                ->select(DB::raw('sum(sdo__ini_) as sini, sum(debe) as debe,sum(haber) as haber,sum(sdo__fin_) as sfin'))
                ->where('cuenta', 'like', '%' . $this->search . '%')
                ->where('cuenta','like','%'.'000000'.'%')
                ->where('nivel','=',100000)
                ->orWhere('nombre', 'like', '%' . $this->search . '%')
                ->where(function($q){
                                        $q->orwhere('sdo__ini_', '!=', 0)
                                        ->orWhere('debe', '!=', 0)
                                        ->orWhere('haber', '!=', 0)
                                        ->orWhere('sdo__fin_', '!=', 0);
                                        })                    
                ->get();
    }
    
    public function render()
    {
        logger('Valor actual de $search: ' . $this->search);
        $vempresa = DB::table('empresas')
        ->where('siglas', $this->empresa)
        ->first();
        $vanio = $this->anio;
        try {
            if (trim($this->search) === '') {
                //dd('Entró al bloque SIN búsqueda');
                //$this->resetPage();
                $registros=$this->tablacompleta();
                $sumas=$this->sumatablacompleta();
                $this->regs= $registros->count();
            } else {
           //     dd('Entró al bloque CON búsqueda: ' . $this->search);
                //$this->resetPage();
                $registros = $this->tablaconfiltro();
                $sumas=$this->sumatablaconfiltro();
                if ($registros->count() == 0 && $this->regs > 0) {
                  //  $this->resetPage();
                    $registros = $this->tablacompleta();
                    $sumas=$this->sumatablacompleta();
                }
            }
        } catch (\Exception $e) {
            $registros = collect();
            logger()->error('Error al consultar tabla: ' . $e->getMessage());
        }
        //dd($sumas);
        return view('livewire.tabla-balanza', [
            'vempresa' => $vempresa,
            'vanio' => $vanio,
            'tabla' => $this->tabla,
            'registros' => $registros,
            'sumas'=> $sumas,
        ]);
    }
}
