<?php
namespace App\Livewire\Patients;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Patient;

class PatientIndex extends Component
{
    use WithPagination;

    public string $search = '';
    public bool $showDeleteModal = false;
    public ?int $deleteId = null;

    public function updatingSearch(): void { $this->resetPage(); }

    public function confirmDelete(int $id): void
    {
        $this->deleteId = $id;
        $this->showDeleteModal = true;
    }

    public function delete(): void
    {
        Patient::findOrFail($this->deleteId)->delete();
        $this->showDeleteModal = false;
        session()->flash('success', 'Patient supprimé.');
    }

    public function render()
    {
        $patients = Patient::query()
            ->when($this->search, fn($q) =>
                $q->where('nom', 'like', "%{$this->search}%")
                  ->orWhere('prenom', 'like', "%{$this->search}%")
                  ->orWhere('telephone', 'like', "%{$this->search}%")
                  ->orWhere('cin', 'like', "%{$this->search}%")
            )
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('livewire.patients.index', compact('patients'))
            ->layout('layouts.app');
    }
}