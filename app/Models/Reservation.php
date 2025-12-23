<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    use HasFactory;

    protected $fillable = [
        'reference',
        'client_id',
        'lead_id',
        'status',
        'date_debut',
        'date_fin',
        'details_rooms',
        'details_conference_rooms',
        'details_services',
        'payments',
        'total_remise',
        'total_tva',
        'total_HT',
        'total_TTC',
        'created_by',
        'identite_client'
    ];

    protected $casts = [
        'details_rooms' => 'array',
        'details_conference_rooms' => 'array',
        'details_services' => 'array',
        'payments' => 'array',
        'identite_client' => 'array',
        'date_debut' => 'date',
        'date_fin' => 'date',
        'total_remise' => 'decimal:2',
        'total_tva' => 'decimal:2',
        'total_HT' => 'decimal:2',
        'total_TTC' => 'decimal:2'
    ];
}
