<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vehicule extends Model
{
    use HasFactory;

    protected $table = 'vehicules';

    protected $fillable = [
        'marque', 'modele', 'immatriculation', 'nombre_places', 'statut'
    ];

    public function voyages()
    {
        return $this->hasMany(Voyage::class);
    }
}
