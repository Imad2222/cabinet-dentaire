<?php
namespace App\Livewire\Facturation;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Facture;

class FactureIndex extends Component
{
    use WithPagination;

    public string $filterStatut = '';

    public function render()
    {
        $factures = Facture::with(['patient', 'rendezvous.service'])
            ->when($this->filterStatut, fn($q) =>
                $q->where('statut_paiement', $this->filterStatut)
            )
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        $stats = [
            'total'   => Facture::sum('montant_total'),
            'paye'    => Facture::where('statut_paiement', 'paye')->sum('montant_paye'),
            'impaye'  => Facture::where('statut_paiement', 'impaye')->sum('montant_total'),
        ];

        return view('livewire.facturation.index', compact('factures', 'stats'))
            ->layout('layouts.app');
    }
}