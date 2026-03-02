<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = [
        'nom', 'description', 'prix', 'duree_estimee',
        'categorie', 'couleur', 'actif'
    ];

    protected $casts = ['actif' => 'boolean'];

    public function rendezvous()
    {
        return $this->hasMany(Rendezvous::class);
    }
}