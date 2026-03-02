<?php
namespace App\Livewire\Services;

use Livewire\Component;
use App\Models\Service;

class ServiceForm extends Component
{
    public ?Service $service = null;
    public bool $isEdit = false;

    public string $nom = '';
    public string $description = '';
    public float $prix = 0;
    public int $duree_estimee = 30;
    public string $categorie = 'soin';
    public string $couleur = '#3B82F6';
    public bool $actif = true;

    protected function rules(): array
    {
        return [
            'nom'          => 'required|string|max:100',
            'description'  => 'nullable|string',
            'prix'         => 'required|numeric|min:0',
            'duree_estimee'=> 'required|integer|min:5',
            'categorie'    => 'required|string',
            'couleur'      => 'required|string',
            'actif'        => 'boolean',
        ];
    }

    // public function mount(?int $service = null): void
    // {
    //     if ($service) {
    //         $this->isEdit       = true;
    //         $this->service      = Service::findOrFail($service);
    //         $this->nom          = $this->service->nom;
    //         $this->description  = $this->service->description ?? '';
    //         $this->prix         = $this->service->prix;
    //         $this->duree_estimee= $this->service->duree_estimee;
    //         $this->categorie    = $this->service->categorie;
    //         $this->couleur      = $this->service->couleur;
    //         $this->actif        = $this->service->actif;
    //     }
    // }

    public function mount(?Service $service = null): void
{
    if ($service && $service->exists) {
        $this->isEdit        = true;
        $this->service       = $service;
        $this->nom           = $service->nom;
        $this->description   = $service->description ?? '';
        $this->prix          = $service->prix;
        $this->duree_estimee = $service->duree_estimee;
        $this->categorie     = $service->categorie;
        $this->couleur       = $service->couleur;
        $this->actif         = $service->actif;
    }
}

    public function save(): void
    {
        $this->validate();
        $data = [
            'nom'          => $this->nom,
            'description'  => $this->description,
            'prix'         => $this->prix,
            'duree_estimee'=> $this->duree_estimee,
            'categorie'    => $this->categorie,
            'couleur'      => $this->couleur,
            'actif'        => $this->actif,
        ];

        if ($this->isEdit) {
            $this->service->update($data);
            session()->flash('success', 'Service modifié.');
        } else {
            Service::create($data);
            session()->flash('success', 'Service créé.');
        }
        $this->redirect(route('services.index'));
    }

    public function render()
    {
        return view('livewire.services.form')->layout('layouts.app');
    }
}