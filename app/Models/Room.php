<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    use HasFactory;

    protected $fillable = [
        'reference_code',
        'nom',
        'type',
        'description',
        'capacite_personnes',
        'etage',
        'numero',
        'superficie_m2',
        'etat',
        'statut_nettoyage',
        'prix_nuit_HT',
        'prix_nuit_TTC',
        'taxes_applicables',
        'photos',
        'amenities'
    ];

    protected $casts = [
        'taxes_applicables' => 'array',
        'photos' => 'array',
        'amenities' => 'array',
        'prix_nuit_HT' => 'decimal:2',
        'prix_nuit_TTC' => 'decimal:2',
        'superficie_m2' => 'decimal:2'
    ];
}
