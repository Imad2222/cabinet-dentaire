<?php
namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\User;
use App\Models\Dentiste;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;

class UtilisateursIndex extends Component
{
    // Liste
    public string $search = '';

    // Modal
    public bool $showModal    = false;
    public bool $showDeleteModal = false;
    public bool $isEdit       = false;
    public ?int $deleteId     = null;
    public ?int $editUserId   = null;

    // Champs user
    public string $name     = '';
    public string $email    = '';
    public string $password = '';
    public string $role     = 'secretaire';

    // Champs dentiste (si rôle = dentiste)
    public string $specialite              = '';
    public string $telephone_professionnel = '';
    public string $numero_ordre            = '';
    public string $heure_debut             = '08:00';
    public string $heure_fin               = '18:00';
    public int    $duree_consultation      = 30;
    public array  $jours_travail           = ['lundi','mardi','mercredi','jeudi','vendredi'];
    public array  $joursDisponibles        = ['lundi','mardi','mercredi','jeudi','vendredi','samedi','dimanche'];

    protected function rules(): array
    {
        $emailRule = $this->isEdit
            ? 'required|email|unique:users,email,' . ($this->editUserId ?? 0)
            : 'required|email|unique:users,email';

        $rules = [
            'name'     => 'required|string|max:100',
            'email'    => $emailRule,
            'password' => $this->isEdit ? 'nullable|min:8' : 'required|min:8',
            'role'     => 'required|in:admin,dentiste,secretaire,patient',
        ];

        if ($this->role === 'dentiste') {
            $rules['specialite']              = 'required|string|max:100';
            $rules['telephone_professionnel'] = 'required|string|max:20';
            $rules['numero_ordre']            = 'required|string|max:50';
        }

        return $rules;
    }

    public function updatingSearch(): void { }

    // Ouvrir modal création
    public function creer(): void
    {
        $this->resetChamps();
        $this->isEdit     = false;
        $this->showModal  = true;
    }

    // Ouvrir modal modification
    public function modifier(int $userId): void
    {
        $user = User::with('roles', 'dentiste')->findOrFail($userId);

        $this->isEdit      = true;
        $this->editUserId  = $userId;
        $this->name        = $user->name;
        $this->email       = $user->email;
        $this->password    = '';
        $this->role        = $user->getRoleNames()->first() ?? 'secretaire';

        if ($user->dentiste) {
            $d = $user->dentiste;
            $this->specialite              = $d->specialite;
            $this->telephone_professionnel = $d->telephone_professionnel;
            $this->numero_ordre            = $d->numero_ordre;
            $this->heure_debut             = $d->heure_debut;
            $this->heure_fin               = $d->heure_fin;
            $this->duree_consultation      = $d->duree_consultation;
            $this->jours_travail           = $d->jours_travail ?? [];
        }

        $this->showModal = true;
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
            $user = User::findOrFail($this->editUserId);

            $updateData = ['name' => $this->name, 'email' => $this->email];
            if ($this->password) {
                $updateData['password'] = Hash::make($this->password);
            }
            $user->update($updateData);

            // Mettre à jour le rôle
            $user->syncRoles([$this->role]);

            // Gérer le profil dentiste
            if ($this->role === 'dentiste') {
                $dentisteData = [
                    'specialite'              => $this->specialite,
                    'telephone_professionnel' => $this->telephone_professionnel,
                    'numero_ordre'            => $this->numero_ordre,
                    'heure_debut'             => $this->heure_debut,
                    'heure_fin'               => $this->heure_fin,
                    'duree_consultation'      => $this->duree_consultation,
                    'jours_travail'           => $this->jours_travail,
                ];

                if ($user->dentiste) {
                    $user->dentiste->update($dentisteData);
                } else {
                    Dentiste::create(array_merge($dentisteData, ['user_id' => $user->id]));
                }
            } else {
                // Si le rôle change depuis dentiste, désactiver le profil dentiste
                if ($user->dentiste) {
                    $user->dentiste->update(['actif' => false]);
                }
            }

            session()->flash('success', 'Utilisateur modifié avec succès.');

        } else {
            // Créer user
            $user = User::create([
                'name'              => $this->name,
                'email'             => $this->email,
                'password'          => Hash::make($this->password),
                'email_verified_at' => now(),
            ]);
            $user->assignRole($this->role);

            // Créer profil dentiste si nécessaire
            if ($this->role === 'dentiste') {
                Dentiste::create([
                    'user_id'                 => $user->id,
                    'specialite'              => $this->specialite,
                    'telephone_professionnel' => $this->telephone_professionnel,
                    'numero_ordre'            => $this->numero_ordre,
                    'heure_debut'             => $this->heure_debut,
                    'heure_fin'               => $this->heure_fin,
                    'duree_consultation'      => $this->duree_consultation,
                    'jours_travail'           => $this->jours_travail,
                    'actif'                   => true,
                ]);
            }

            session()->flash('success', 'Utilisateur créé avec succès.');
        }

        $this->showModal = false;
        $this->resetChamps();
    }

    public function confirmDelete(int $id): void
    {
        // Empêcher de supprimer son propre compte
        if ($id === auth()->id()) {
            session()->flash('error', 'Vous ne pouvez pas supprimer votre propre compte.');
            return;
        }
        $this->deleteId       = $id;
        $this->showDeleteModal = true;
    }

    public function delete(): void
    {
        $user = User::findOrFail($this->deleteId);

        // Supprimer le profil dentiste si existe
        if ($user->dentiste) {
            $user->dentiste->delete();
        }

        $user->delete();

        $this->showDeleteModal = false;
        session()->flash('success', 'Utilisateur supprimé.');
    }

    private function resetChamps(): void
    {
        $this->name                    = '';
        $this->email                   = '';
        $this->password                = '';
        $this->role                    = 'secretaire';
        $this->specialite              = '';
        $this->telephone_professionnel = '';
        $this->numero_ordre            = '';
        $this->heure_debut             = '08:00';
        $this->heure_fin               = '18:00';
        $this->duree_consultation      = 30;
        $this->jours_travail           = ['lundi','mardi','mercredi','jeudi','vendredi'];
        $this->editUserId              = null;
        $this->resetValidation();
    }

    public function render()
    {
        $utilisateurs = User::with('roles', 'dentiste')
            ->when($this->search, fn($q) =>
                $q->where('name', 'like', "%{$this->search}%")
                  ->orWhere('email', 'like', "%{$this->search}%")
            )
            ->orderBy('name')
            ->get();

        $roles = Role::all();

        return view('livewire.admin.utilisateurs', compact('utilisateurs', 'roles'))
            ->layout('layouts.app');
    }
}