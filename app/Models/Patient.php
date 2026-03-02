<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Patient extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'nom', 'prenom', 'date_naissance', 'sexe', 'telephone',
        'email', 'adresse', 'cin', 'groupe_sanguin', 'allergies',
        'antecedents_medicaux', 'mutuelle', 'numero_mutuelle'
    ];

    protected $casts = ['date_naissance' => 'date'];

    public function getNomCompletAttribute(): string
    {
        return $this->prenom . ' ' . $this->nom;
    }

    public function getAgeAttribute(): int
    {
        return $this->date_naissance->age;
    }

    public function rendezvous()
    {
        return $this->hasMany(Rendezvous::class);
    }

    public function dossiersMedicaux()
    {
        return $this->hasMany(DossierMedical::class);
    }

    public function factures()
    {
        return $this->hasMany(Facture::class);
    }
}