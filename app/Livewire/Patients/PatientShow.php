<?php
namespace App\Livewire\Patients;

use Livewire\Component;
use App\Models\Patient;

class PatientShow extends Component
{
    public Patient $patient;

    // Corrigé : on accepte le modèle Patient directement
    public function mount(Patient $patient): void
    {
        // On charge les relations nécessaires
        $this->patient = $patient->load([
            'rendezvous.service',
            'rendezvous.dentiste.user',
            'dossiersMedicaux.dentiste.user',
            'factures'
        ]);
    }

    public function render()
    {
        return view('livewire.patients.show')->layout('layouts.app');
    }
}