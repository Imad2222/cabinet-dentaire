<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Rendezvous extends Model
{
    use HasFactory;

    protected $table = 'rendezvous';

    protected $fillable = [
        'patient_id', 'dentiste_id', 'service_id', 'date_heure',
        'duree', 'statut', 'notes', 'motif_annulation', 'created_by'
    ];

    protected $casts = ['date_heure' => 'datetime'];

    public function patient()  { return $this->belongsTo(Patient::class); }
    public function dentiste() { return $this->belongsTo(Dentiste::class); }
    public function service()  { return $this->belongsTo(Service::class); }
    public function createur() { return $this->belongsTo(User::class, 'created_by'); }
    public function dossier()  { return $this->hasOne(DossierMedical::class); }
    public function facture()  { return $this->hasOne(Facture::class); }

    public function getStatutBadgeAttribute(): string
    {
        return match($this->statut) {
            'en_attente' => 'warning',
            'confirme'   => 'info',
            'en_cours'   => 'primary',
            'termine'    => 'success',
            'annule'     => 'danger',
            'absent'     => 'secondary',
            default      => 'secondary'
        };
    }
}