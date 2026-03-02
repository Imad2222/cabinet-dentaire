<?php
namespace App\Livewire\Rendezvous;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Rendezvous;
use App\Models\Dentiste;

class RendezvousIndex extends Component
{
    use WithPagination;

    public string $search = '';
    public string $filterStatut = '';
    public string $filterDentiste = '';
    public string $filterDate = '';
    public ?int $confirmAnnulerId = null;
    public bool $showAnnulerModal = false;

    public function updatingSearch(): void   { $this->resetPage(); }
    public function updatingFilterStatut(): void  { $this->resetPage(); }

    public function confirmerAnnuler(int $id): void
    {
        $this->confirmAnnulerId = $id;
        $this->showAnnulerModal = true;
    }

    public function annuler(): void
    {
        Rendezvous::findOrFail($this->confirmAnnulerId)
            ->update(['statut' => 'annule']);
        $this->showAnnulerModal = false;
        session()->flash('success', 'Rendez-vous annulé.');
    }

    public function render()
    {
        $rendezvous = Rendezvous::with(['patient', 'dentiste.user', 'service'])
            ->when($this->search, fn($q) =>
                $q->whereHas('patient', fn($p) =>
                    $p->where('nom', 'like', "%{$this->search}%")
                      ->orWhere('prenom', 'like', "%{$this->search}%")
                )
            )
            ->when($this->filterStatut, fn($q) =>
                $q->where('statut', $this->filterStatut)
            )
            ->when($this->filterDentiste, fn($q) =>
                $q->where('dentiste_id', $this->filterDentiste)
            )
            ->when($this->filterDate, fn($q) =>
                $q->whereDate('date_heure', $this->filterDate)
            )
            ->orderBy('date_heure', 'desc')
            ->paginate(10);

        $dentistes = Dentiste::with('user')->where('actif', true)->get();

        return view('livewire.rendezvous.index', compact('rendezvous', 'dentistes'))
            ->layout('layouts.app');
    }
}