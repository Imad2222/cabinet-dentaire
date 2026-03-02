<?php
namespace App\Livewire\Dentistes;

use Livewire\Component;
use App\Models\Dentiste;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DentisteForm extends Component
{
    public ?Dentiste $dentiste = null;
    public bool $isEdit = false;

    public string $name = '';
    public string $email = '';
    public string $password = '';
    public string $specialite = '';
    public string $telephone_professionnel = '';
    public string $numero_ordre = '';
    public string $bio = '';
    public string $heure_debut = '08:00';
    public string $heure_fin = '18:00';
    public int $duree_consultation = 30;
    public bool $actif = true;
    public array $jours_travail = ['lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi'];
    public array $joursDisponibles = ['lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi', 'samedi', 'dimanche'];

    protected function rules(): array
    {
        $emailRule = $this->isEdit
            ? 'required|email|unique:users,email,' . ($this->dentiste?->user_id ?? 0)
            : 'required|email|unique:users,email';

        return [
            'name'                    => 'required|string|max:100',
            'email'                   => $emailRule,
            'password'                => $this->isEdit ? 'nullable|min:8' : 'required|min:8',
            'specialite'              => 'required|string|max:100',
            'telephone_professionnel' => 'required|string|max:20',
            'numero_ordre'            => 'required|string|max:50',
            'heure_debut'             => 'required',
            'heure_fin'               => 'required',
            'duree_consultation'      => 'required|integer|min:10',
            'jours_travail'           => 'required|array|min:1',
        ];
    }

    public function mount(?Dentiste $dentiste = null): void
    {
        if ($dentiste && $dentiste->exists) {
            $this->isEdit                  = true;
            $this->dentiste                = $dentiste;
            $this->name                    = $dentiste->user->name;
            $this->email                   = $dentiste->user->email;
            $this->specialite              = $dentiste->specialite;
            $this->telephone_professionnel = $dentiste->telephone_professionnel;
            $this->numero_ordre            = $dentiste->numero_ordre;
            $this->bio                     = $dentiste->bio ?? '';
            $this->heure_debut             = $dentiste->heure_debut;
            $this->heure_fin               = $dentiste->heure_fin;
            $this->duree_consultation      = $dentiste->duree_consultation;
            $this->actif                   = $dentiste->actif;
            $this->jours_travail           = $dentiste->jours_travail ?? [];
        }
    }

    public function toggleJour(string $jour): void
    {
        if (in_array($jour, $this->jours_travail)) {
            $this->jours_travail = array_values(array_diff($this->jours_travail, [$jour]));
        } else {
            $this->jours_travail[] = $jour;
        }
    }

    public function save(): void
    {
        $this->validate();

        if ($this->isEdit) {
            $updateUser = ['name' => $this->name, 'email' => $this->email];
            if ($this->password) {
                $updateUser['password'] = Hash::make($this->password);
            }
            $this->dentiste->user->update($updateUser);

            $this->dentiste->update([
                'specialite'              => $this->specialite,
                'telephone_professionnel' => $this->telephone_professionnel,
                'numero_ordre'            => $this->numero_ordre,
                'bio'                     => $this->bio,
                'heure_debut'             => $this->heure_debut,
                'heure_fin'               => $this->heure_fin,
                'duree_consultation'      => $this->duree_consultation,
                'actif'                   => $this->actif,
                'jours_travail'           => $this->jours_travail,
            ]);

            session()->flash('success', 'Dentiste modifié avec succès.');
        } else {
            $user = User::create([
                'name'              => $this->name,
                'email'             => $this->email,
                'password'          => Hash::make($this->password),
                'email_verified_at' => now(),
            ]);
            $user->assignRole('dentiste');

            Dentiste::create([
                'user_id'                 => $user->id,
                'specialite'              => $this->specialite,
                'telephone_professionnel' => $this->telephone_professionnel,
                'numero_ordre'            => $this->numero_ordre,
                'bio'                     => $this->bio,
                'heure_debut'             => $this->heure_debut,
                'heure_fin'               => $this->heure_fin,
                'duree_consultation'      => $this->duree_consultation,
                'actif'                   => $this->actif,
                'jours_travail'           => $this->jours_travail,
            ]);

            session()->flash('success', 'Dentiste créé avec succès.');
        }

        $this->redirect(route('dentistes.index'));
    }

    public function render()
    {
        return view('livewire.dentistes.form')->layout('layouts.app');
    }
}