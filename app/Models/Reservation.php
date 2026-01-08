<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    use HasFactory;

    protected $table = 'reservations';

    protected $fillable = [
        'utilisateur_id', 'voyage_id', 'nombre_places', 'date_reservation', 'statut'
    ];

    public function utilisateur()
    {
        return $this->belongsTo(Utilisateur::class);
    }

    public function voyage()
    {
        return $this->belongsTo(Voyage::class);
    }

    public function paiement()
    {
        return $this->hasOne(Paiement::class);
    }

    public function historiques()
    {
        return $this->hasMany(Historique::class);
    }
}
