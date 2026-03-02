<?php
namespace App\Livewire\DossierMedical;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\DossierMedical;
use App\Models\Rendezvous;

class DossierForm extends Component
{
    use WithFileUploads;

    public int $rendezvous_id;
    public ?Rendezvous $rendezvous = null;
    public ?DossierMedical $dossier = null;
    public bool $isEdit = false;

    public string $diagnostic = '';
    public string $traitement_effectue = '';
    public string $traitement_recommande = '';
    public array $dents_traitees = [];
    public string $observations = '';
    public string $prochain_rdv_recommande = '';
    public $radio = null;

    // Schéma dentaire adulte (32 dents)
    public array $schema_dentaire = [
        'superieur_droit'  => [18, 17, 16, 15, 14, 13, 12, 11],
        'superieur_gauche' => [21, 22, 23, 24, 25, 26, 27, 28],
        'inferieur_droit'  => [48, 47, 46, 45, 44, 43, 42, 41],
        'inferieur_gauche' => [31, 32, 33, 34, 35, 36, 37, 38],
    ];

    protected function rules(): array
    {
        return [
            'diagnostic'              => 'required|string|min:5',
            'traitement_effectue'     => 'required|string|min:5',
            'traitement_recommande'   => 'nullable|string',
            'dents_traitees'          => 'nullable|array',
            'observations'            => 'nullable|string',
            'prochain_rdv_recommande' => 'nullable|date|after:today',
            'radio'                   => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ];
    }

    // public function mount(int $rendezvous): void
    // {
    //     $this->rendezvous_id = $rendezvous;
    //     $this->rendezvous    = Rendezvous::with(['patient', 'dentiste.user', 'service'])
    //                             ->findOrFail($rendezvous);

    //     if ($this->rendezvous->dossier) {
    //         $this->isEdit  = true;
    //         $d = $this->rendezvous->dossier;
    //         $this->dossier                  = $d;
    //         $this->diagnostic               = $d->diagnostic;
    //         $this->traitement_effectue      = $d->traitement_effectue;
    //         $this->traitement_recommande    = $d->traitement_recommande ?? '';
    //         $this->dents_traitees           = $d->dents_traitees ?? [];
    //         $this->observations             = $d->observations ?? '';
    //         $this->prochain_rdv_recommande  = $d->prochain_rdv_recommande?->format('Y-m-d') ?? '';
    //     }
    // }

    public function mount(Rendezvous $rendezvous): void
{
    // On garde l'objet complet
    $this->rendezvous = $rendezvous->load([
        'patient',
        'dentiste.user',
        'service',
        'dossier'
    ]);

    $this->rendezvous_id = $rendezvous->id;

    if ($this->rendezvous->dossier) {
        $this->isEdit = true;

        $d = $this->rendezvous->dossier;

        $this->dossier                 = $d;
        $this->diagnostic              = $d->diagnostic;
        $this->traitement_effectue     = $d->traitement_effectue;
        $this->traitement_recommande   = $d->traitement_recommande ?? '';
        $this->dents_traitees          = $d->dents_traitees ?? [];
        $this->observations            = $d->observations ?? '';
        $this->prochain_rdv_recommande = $d->prochain_rdv_recommande?->format('Y-m-d') ?? '';
    }
}
    public function toggleDent(int $numero): void
    {
        if (in_array($numero, $this->dents_traitees)) {
            $this->dents_traitees = array_values(array_diff($this->dents_traitees, [$numero]));
        } else {
            $this->dents_traitees[] = $numero;
        }
    }

    public function save(): void
    {
        $this->validate();

        $data = [
            'patient_id'              => $this->rendezvous->patient_id,
            'rendezvous_id'           => $this->rendezvous_id,
            'dentiste_id'             => $this->rendezvous->dentiste_id,
            'diagnostic'              => $this->diagnostic,
            'traitement_effectue'     => $this->traitement_effectue,
            'traitement_recommande'   => $this->traitement_recommande,
            'dents_traitees'          => $this->dents_traitees,
            'observations'            => $this->observations,
            'prochain_rdv_recommande' => $this->prochain_rdv_recommande ?: null,
        ];

        if ($this->radio) {
            $data['radio_path'] = $this->radio->store('radios', 'public');
        }

        if ($this->isEdit) {
            $this->dossier->update($data);
        } else {
            DossierMedical::create($data);
            $this->rendezvous->update(['statut' => 'termine']);
        }

        session()->flash('success', 'Dossier médical enregistré.');
        $this->redirect(route('rendezvous.index'));
    }

    public function render()
    {
        return view('livewire.dossier-medical.form')->layout('layouts.app');
    }
}