<?php
namespace App\Livewire\Patients;

use Livewire\Component;
use App\Models\Patient;

class PatientForm extends Component
{
    public ?Patient $patient = null;
    public bool $isEdit = false;

    public string $nom = '';
    public string $prenom = '';
    public string $date_naissance = '';
    public string $sexe = 'homme';
    public string $telephone = '';
    public string $email = '';
    public string $adresse = '';
    public string $cin = '';
    public string $groupe_sanguin = '';
    public string $allergies = '';
    public string $antecedents_medicaux = '';
    public string $mutuelle = '';
    public string $numero_mutuelle = '';

    protected function rules(): array
    {
        // $uniqueCin = $this->isEdit
        //     ? 'nullable|unique:patients,cin,' . $this->patient->id
        //     : 'nullable|unique:patients,cin';

        $uniqueCin = $this->isEdit
        ? 'nullable|unique:patients,cin,' . ($this->patient?->id ?? 0)
        : 'nullable|unique:patients,cin';

        return [
            'nom'                  => 'required|string|max:100',
            'prenom'               => 'required|string|max:100',
            'date_naissance'       => 'required|date|before:today',
            'sexe'                 => 'required|in:homme,femme',
            'telephone'            => 'required|string|max:20',
            'email'                => 'nullable|email|max:100',
            'adresse'              => 'nullable|string|max:500',
            'cin'                  => $uniqueCin,
            'groupe_sanguin'       => 'nullable|string|max:5',
            'allergies'            => 'nullable|string',
            'antecedents_medicaux' => 'nullable|string',
            'mutuelle'             => 'nullable|string|max:100',
            'numero_mutuelle'      => 'nullable|string|max:50',
        ];
    }

    // public function mount(?int $patient = null): void
    // {
    //     if ($patient) {
    //         $this->isEdit  = true;
    //         $this->patient = Patient::findOrFail($patient);
    //         $this->nom                  = $this->patient->nom;
    //         $this->prenom               = $this->patient->prenom;
    //         $this->date_naissance       = $this->patient->date_naissance->format('Y-m-d');
    //         $this->sexe                 = $this->patient->sexe;
    //         $this->telephone            = $this->patient->telephone;
    //         $this->email                = $this->patient->email ?? '';
    //         $this->adresse              = $this->patient->adresse ?? '';
    //         $this->cin                  = $this->patient->cin ?? '';
    //         $this->groupe_sanguin       = $this->patient->groupe_sanguin ?? '';
    //         $this->allergies            = $this->patient->allergies ?? '';
    //         $this->antecedents_medicaux = $this->patient->antecedents_medicaux ?? '';
    //         $this->mutuelle             = $this->patient->mutuelle ?? '';
    //         $this->numero_mutuelle      = $this->patient->numero_mutuelle ?? '';
    //     }
    // }

    public function mount(?Patient $patient = null): void
{
    if ($patient && $patient->exists) {
        $this->isEdit                = true;
        $this->patient               = $patient;
        $this->nom                   = $patient->nom;
        $this->prenom                = $patient->prenom;
        $this->date_naissance        = $patient->date_naissance->format('Y-m-d');
        $this->sexe                  = $patient->sexe;
        $this->telephone             = $patient->telephone;
        $this->email                 = $patient->email ?? '';
        $this->adresse               = $patient->adresse ?? '';
        $this->cin                   = $patient->cin ?? '';
        $this->groupe_sanguin        = $patient->groupe_sanguin ?? '';
        $this->allergies             = $patient->allergies ?? '';
        $this->antecedents_medicaux  = $patient->antecedents_medicaux ?? '';
        $this->mutuelle              = $patient->mutuelle ?? '';
        $this->numero_mutuelle       = $patient->numero_mutuelle ?? '';
    }
}

    public function save(): void
    {
        $this->validate();

        $data = [
            'nom'                  => $this->nom,
            'prenom'               => $this->prenom,
            'date_naissance'       => $this->date_naissance,
            'sexe'                 => $this->sexe,
            'telephone'            => $this->telephone,
            'email'                => $this->email,
            'adresse'              => $this->adresse,
            'cin'                  => $this->cin,
            'groupe_sanguin'       => $this->groupe_sanguin,
            'allergies'            => $this->allergies,
            'antecedents_medicaux' => $this->antecedents_medicaux,
            'mutuelle'             => $this->mutuelle,
            'numero_mutuelle'      => $this->numero_mutuelle,
        ];

        if ($this->isEdit) {
            $this->patient->update($data);
            session()->flash('success', 'Patient modifié avec succès.');
        } else {
            Patient::create($data);
            session()->flash('success', 'Patient créé avec succès.');
        }

        $this->redirect(route('patients.index'));
    }

    public function render()
    {
        return view('livewire.patients.form')->layout('layouts.app');
    }
}