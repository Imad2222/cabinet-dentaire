<?php
// app/Models/DemandeRdv.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DemandeRdv extends Model
{
    protected $table = 'demandes_rdv';

    protected $fillable = [
        'nom', 'prenom', 'telephone', 'email',
        'service_souhaite', 'date_souhaitee',
        'dentiste_souhaite', 'message', 'statut'
    ];

    protected $casts = ['date_souhaitee' => 'date'];

    public function getNomCompletAttribute(): string
    {
        return $this->prenom . ' ' . $this->nom;
    }
}