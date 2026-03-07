<?php
namespace App\Livewire\Site;

use Livewire\Component;
use App\Models\Service;
use App\Models\Dentiste;

class PageAccueil extends Component
{
    public function render()
    {
        $services  = Service::where('actif', true)->get();
        $dentistes = Dentiste::with('user')->where('actif', true)->get();

        return view('livewire.site.accueil', compact('services', 'dentistes'))
            ->layout('layouts.site');
    }
}