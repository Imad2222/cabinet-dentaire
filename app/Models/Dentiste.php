<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Dentiste extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'specialite', 'telephone_professionnel',
        'numero_ordre', 'bio', 'photo', 'jours_travail',
        'heure_debut', 'heure_fin', 'duree_consultation', 'actif'
    ];

    protected $casts = [
        'jours_travail' => 'array',
        'actif'         => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function rendezvous()
    {
        return $this->hasMany(Rendezvous::class);
    }

    public function dossiersMedicaux()
    {
        return $this->hasMany(DossierMedical::class);
    }

    public function getNomCompletAttribute(): string
    {
        return 'Dr. ' . $this->user->name;
    }

    public function getCreneauxDisponibles(string $date): array
    {
        $creneaux = [];
        $debut = strtotime($date . ' ' . $this->heure_debut);
        $fin   = strtotime($date . ' ' . $this->heure_fin);
        $duree = $this->duree_consultation * 60;

        $rdvExistants = $this->rendezvous()
            ->whereDate('date_heure', $date)
            ->whereIn('statut', ['en_attente', 'confirme', 'en_cours'])
            ->pluck('date_heure')
            ->map(fn($d) => strtotime($d))
            ->toArray();

        for ($t = $debut; $t < $fin; $t += $duree) {
            if (!in_array($t, $rdvExistants)) {
                $creneaux[] = date('H:i', $t);
            }
        }

        return $creneaux;
    }
}