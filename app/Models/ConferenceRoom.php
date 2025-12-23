<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ConferenceRoom extends Model
{
    use HasFactory;

    protected $fillable = [
        'reference_code',
        'nom',
        'capacite_personnes',
        'equipements',
        'surface_m2',
        'etat',
        'tarif_par_heure_HT',
        'tarif_par_jour_HT',
        'taxes_applicables',
        'photos'
    ];

    protected $casts = [
        'equipements' => 'array',
        'taxes_applicables' => 'array',
        'photos' => 'array',
        'tarif_par_heure_HT' => 'decimal:2',
        'tarif_par_jour_HT' => 'decimal:2',
        'surface_m2' => 'decimal:2'
    ];
}
