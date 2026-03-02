<?php

namespace App\Livewire\Facturation;

use Livewire\Component;
use App\Models\Facture;
use App\Models\Rendezvous;

class FactureForm extends Component
{
    public int $rendezvous_id;
    public ?Facture $facture = null;
    public ?Rendezvous $rendezvous = null;

    public float $montant_total    = 0;
    public float $remise           = 0;
    public float $montant_mutuelle = 0;
    public float $montant_paye     = 0;
    public string $mode_paiement   = 'especes';
    public string $notes           = '';

    public function mount(Rendezvous $rendezvous): void
    {
        $this->rendezvous = $rendezvous->load('service', 'patient', 'dentiste.user');
        $this->rendezvous_id = $rendezvous->id;

        $this->montant_total = $this->rendezvous->service->prix ?? 0;

        if ($this->rendezvous->facture) {
            $f = $this->rendezvous->facture;

            $this->facture          = $f;
            $this->montant_total    = $f->montant_total;
            $this->remise           = $f->remise;
            $this->montant_mutuelle = $f->montant_mutuelle;
            $this->montant_paye     = $f->montant_paye;
            $this->mode_paiement    = $f->mode_paiement ?? 'especes';
            $this->notes            = $f->notes ?? '';
        }
    }

    /* ============================= */
    /* ===== COMPUTED PROPERTY ===== */
    /* ============================= */

    public function getMontantNetProperty(): float
    {
        return $this->montant_total - ($this->montant_total * $this->remise / 100);
    }

    public function getMontantRestantProperty(): float
    {
        return max(
            0,
            $this->montant_net - $this->montant_mutuelle - $this->montant_paye
        );
    }

    public function getStatutPaiementProperty(): string
    {
        if ($this->montant_restant <= 0) {
            return 'paye';
        }

        if ($this->montant_paye > 0) {
            return 'partiel';
        }

        return 'impaye';
    }

    protected function rules(): array
    {
        return [
            'montant_total'    => 'required|numeric|min:0',
            'remise'           => 'required|numeric|min:0|max:100',
            'montant_mutuelle' => 'required|numeric|min:0',
            'montant_paye'     => 'required|numeric|min:0',
            'mode_paiement'    => 'required|in:especes,carte,cheque,virement',
            'notes'            => 'nullable|string',
        ];
    }

    public function save(): void
    {
        $this->validate();

        $data = [
            'patient_id'       => $this->rendezvous->patient_id,
            'rendezvous_id'    => $this->rendezvous_id,
            'montant_total'    => $this->montant_total,
            'remise'           => $this->remise,
            'montant_mutuelle' => $this->montant_mutuelle,
            'montant_paye'     => $this->montant_paye,
            'mode_paiement'    => $this->mode_paiement,
            'statut_paiement'  => $this->statut_paiement,
            'notes'            => $this->notes,
        ];

        if ($this->facture) {
            $this->facture->update($data);
        } else {
            $data['numero'] = Facture::generateNumero();
            Facture::create($data);
        }

        session()->flash('success', 'Facture enregistrée avec succès.');
        $this->redirect(route('factures.index'));
    }

    public function render()
    {
        return view('livewire.facturation.form')
            ->layout('layouts.app');
    }
}