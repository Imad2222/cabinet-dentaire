<?php
namespace App\Livewire\Rendezvous;

use Livewire\Component;
use App\Models\Rendezvous;
use App\Models\Patient;
use App\Models\Dentiste;
use App\Models\Service;

class RendezvousForm extends Component
{
    public ?Rendezvous $rendezvous = null;
    public bool $isEdit = false;

    public ?int $patient_id = null;
    public ?int $dentiste_id = null;
    public ?int $service_id = null;
    public string $date_selectionnee = '';
    public string $heure_selectionnee = '';
    public string $notes = '';
    public string $statut = 'en_attente';
    public array $creneaux = [];

    protected function rules(): array
    {
        return [
            'patient_id'         => 'required|exists:patients,id',
            'dentiste_id'        => 'required|exists:dentistes,id',
            'service_id'         => 'required|exists:services,id',
            'date_selectionnee'  => 'required|date',
            'heure_selectionnee' => 'required',
            'notes'              => 'nullable|string|max:1000',
        ];
    }

    public function mount(?Rendezvous $rendezvous = null): void
    {
        if ($rendezvous && $rendezvous->exists) {
            $this->isEdit             = true;
            $this->rendezvous         = $rendezvous;
            $this->patient_id         = $rendezvous->patient_id;
            $this->dentiste_id        = $rendezvous->dentiste_id;
            $this->service_id         = $rendezvous->service_id;
            $this->date_selectionnee  = $rendezvous->date_heure->format('Y-m-d');
            $this->heure_selectionnee = $rendezvous->date_heure->format('H:i');
            $this->notes              = $rendezvous->notes ?? '';
            $this->statut             = $rendezvous->statut;
            $this->chargerCreneaux();
        }
    }

    public function updatedDentisteId(): void      { $this->chargerCreneaux(); }
    public function updatedDateSelectionnee(): void { $this->chargerCreneaux(); }

    private function chargerCreneaux(): void
    {
        if ($this->dentiste_id && $this->date_selectionnee) {
            $dentiste = Dentiste::find($this->dentiste_id);
            $this->creneaux = $dentiste
                ? $dentiste->getCreneauxDisponibles($this->date_selectionnee)
                : [];
        }
    }

    public function save(): void
    {
        $this->validate();

        $service   = Service::find($this->service_id);
        $dateHeure = $this->date_selectionnee . ' ' . $this->heure_selectionnee;

        $data = [
            'patient_id'  => $this->patient_id,
            'dentiste_id' => $this->dentiste_id,
            'service_id'  => $this->service_id,
            'date_heure'  => $dateHeure,
            'duree'       => $service->duree_estimee,
            'notes'       => $this->notes,
            'statut'      => $this->statut,
            'created_by'  => auth()->id(),
        ];

        if ($this->isEdit) {
            $this->rendezvous->update($data);
            session()->flash('success', 'Rendez-vous modifié.');
        } else {
            Rendezvous::create($data);
            session()->flash('success', 'Rendez-vous créé avec succès.');
        }

        $this->redirect(route('rendezvous.index'));
    }

    public function render()
    {
        $patients  = Patient::orderBy('nom')->get();
        $dentistes = Dentiste::with('user')->where('actif', true)->get();
        $services  = Service::where('actif', true)->orderBy('nom')->get();

        return view('livewire.rendezvous.form', compact('patients', 'dentistes', 'services'))
            ->layout('layouts.app');
    }
}