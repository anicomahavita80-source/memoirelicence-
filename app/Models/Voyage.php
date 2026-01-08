<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Voyage extends Model
{
    use HasFactory;

    protected $table = 'voyages';

    protected $fillable = [
        'vehicule_id', 'region_depart', 'region_arrivee', 'date_depart', 
        'date_arrivee', 'places_totales', 'places_reservees', 'statut'
    ];

    public function vehicule()
    {
        return $this->belongsTo(Vehicule::class);
    }

    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }
}
