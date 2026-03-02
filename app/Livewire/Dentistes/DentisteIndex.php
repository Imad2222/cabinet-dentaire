<?php
namespace App\Livewire\Dentistes;

use Livewire\Component;
use App\Models\Dentiste;

class DentisteIndex extends Component
{
    public function render()
    {
        $dentistes = Dentiste::with('user')->get();
        return view('livewire.dentistes.index', compact('dentistes'))
            ->layout('layouts.app');
    }
}