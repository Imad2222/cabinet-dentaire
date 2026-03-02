<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Facture extends Model
{
    protected $fillable = [
        'numero', 'patient_id', 'rendezvous_id', 'montant_total',
        'montant_paye', 'remise', 'montant_mutuelle',
        'statut_paiement', 'mode_paiement', 'date_echeance', 'notes'
    ];

    protected $casts = ['date_echeance' => 'date'];

    public function patient()    { return $this->belongsTo(Patient::class); }
    public function rendezvous() { return $this->belongsTo(Rendezvous::class); }

    public function getMontantRestantAttribute(): float
    {
        return $this->montant_total - $this->montant_paye - $this->montant_mutuelle;
    }

    public static function generateNumero(): string
    {
        $last = static::latest()->first();
        $num  = $last ? intval(substr($last->numero, -4)) + 1 : 1;
        return 'FAC-' . date('Y') . '-' . str_pad($num, 4, '0', STR_PAD_LEFT);
    }
}