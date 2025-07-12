<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\On;

class TablaBalanza extends Component
{
    public $empresa;
    public $mes;
    public $anio;
    public $tabla;
    public Collection $registros;
    public $search;

    public function mount($empresa, $mes, $anio)
    {
        $this->empresa = $empresa;
        $this->mes = $mes;
        $this->anio = $anio;
        $this->tabla = strtolower($empresa . $anio . 'bala');
        $this->registros = collect();
        $this->cargarDatos();
        $this->search="PRUEBA";
    }

    public function updatedSearch()
    {
        dd($this->search);
        logger('Se actualizó search: ' . $this->search);
        $this->cargarDatos();
    }

    public function cargarDatos()
    {
        try {
            $this->registros = trim($this->search) === ''
                ? DB::table($this->tabla)->get()
                : DB::table($this->tabla)
                    ->where('cuenta', 'like', '%' . $this->search . '%')
                    ->orWhere('nombre', 'like', '%' . $this->search . '%')
                    ->get();
        } catch (\Exception $e) {
            $this->registros = collect();
            logger()->error('Error al consultar tabla: ' . $e->getMessage());
        }
    }

    public function render()
    {
        $vempresa = DB::table('empresas')
        ->where('siglas', $this->empresa)->first();
        $vanio = $this->anio;

        // Hace que el componente se vuelva a renderizar cuando cambia search
        $search = $this->search;

        return view('livewire.tabla-balanza', compact('vempresa', 'vanio', 'search'));
    }
}
