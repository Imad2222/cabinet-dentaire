<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class DossierMedical extends Model
{
    use HasFactory;

    protected $table = 'dossiers_medicaux';

    protected $fillable = [
        'patient_id',
        'rendezvous_id',
        'dentiste_id',
        'diagnostic',
        'traitement_effectue',
        'traitement_recommande',
        'dents_traitees',
        'observations',
        'prochain_rdv_recommande',
        'radio_path',
    ];

    /**
     * Cast automatique des champs
     */
    protected $casts = [
        'dents_traitees' => 'array',   // 🔥 CORRIGE TON ERREUR
        'prochain_rdv_recommande' => 'date',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relations
    |--------------------------------------------------------------------------
    */

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function dentiste()
    {
        return $this->belongsTo(Dentiste::class);
    }

    public function rendezvous()
    {
        return $this->belongsTo(Rendezvous::class);
    }
}