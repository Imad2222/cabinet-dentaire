<?php
namespace App\Livewire;

use Livewire\Component;
use App\Models\Patient;
use App\Models\Rendezvous;
use App\Models\Facture;
use App\Models\Dentiste;
use Carbon\Carbon;

class Dashboard extends Component
{
    public string $filtreDate = 'aujourd_hui';
    public string $datePersonnalisee = '';

    public function render()
    {
        $aujourdhui = Carbon::now()->format('Y-m-d');
        $debutSem   = Carbon::now()->startOfWeek()->format('Y-m-d');
        $finSem     = Carbon::now()->endOfWeek()->format('Y-m-d');

        // Déterminer la date filtrée
        $dateFiltre = match($this->filtreDate) {
            'aujourd_hui'  => Carbon::now()->format('Y-m-d'),
            'demain'       => Carbon::now()->addDay()->format('Y-m-d'),
            'apres_demain' => Carbon::now()->addDays(2)->format('Y-m-d'),
            'semaine'      => null, // plage
            'personnalise' => $this->datePersonnalisee ?: $aujourdhui,
            default        => $aujourdhui,
        };

        // Query RDV selon filtre
        $query = Rendezvous::with(['patient', 'dentiste.user', 'service']);

        if ($this->filtreDate === 'semaine') {
            $query->whereRaw('DATE(date_heure) >= ?', [$debutSem])
                  ->whereRaw('DATE(date_heure) <= ?', [$finSem]);
        } else {
            $query->whereRaw('DATE(date_heure) = ?', [$dateFiltre]);
        }

        $rdv_filtres = $query->orderBy('date_heure', 'asc')->get();

        // Stats toujours basées sur aujourd'hui
        $stats = [
            'total_patients' => Patient::count(),

            'rdv_today' => Rendezvous::whereRaw('DATE(date_heure) = ?', [$aujourdhui])
                ->whereNotIn('statut', ['annule'])
                ->count(),

            'rdv_semaine' => Rendezvous::whereRaw('DATE(date_heure) >= ?', [$debutSem])
                ->whereRaw('DATE(date_heure) <= ?', [$finSem])
                ->whereNotIn('statut', ['annule'])
                ->count(),

            'chiffre_affaires' => Facture::where('statut_paiement', 'paye')
                ->whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->sum('montant_paye'),

            'total_dentistes'   => Dentiste::where('actif', true)->count(),
            'factures_impayees' => Facture::where('statut_paiement', 'impaye')->count(),
        ];

        // Label du filtre actif
        $labelFiltre = match($this->filtreDate) {
            'aujourd_hui'  => "Aujourd'hui " . Carbon::now()->format('d/m/Y'),
            'demain'       => "Demain " . Carbon::now()->addDay()->format('d/m/Y'),
            'apres_demain' => "Après-demain " . Carbon::now()->addDays(2)->format('d/m/Y'),
            'semaine'      => "Cette semaine ({$debutSem} → {$finSem})",
            'personnalise' => "Le " . ($this->datePersonnalisee
                                ? Carbon::parse($this->datePersonnalisee)->format('d/m/Y')
                                : '...'),
            default        => "Aujourd'hui",
        };

        return view('livewire.dashboard', compact(
            'stats', 'rdv_filtres', 'labelFiltre'
        ))->layout('layouts.app');
    }
}