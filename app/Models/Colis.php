<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Colis extends Model
{
    // Définir l'accessibilité de nos propriétés
    protected $fillable = [
        'adress_dep',
        'adress_arr',
        'weight',
        'tracking_number',
        'status'
    ];
}

