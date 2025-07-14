<?php

namespace App\Livewire;

use Livewire\Component;

class TestSearch extends Component
{
    public string $search = '';

    public function updatedSearch($value)
    {
        logger('TestSearch - Valor actualizado: ' . $value);
    }

    public function render()
    {
        // dd('Render funcionando');
        return view('livewire.test-search', [
            'search' => $this->search,
        ]);
    }
}
