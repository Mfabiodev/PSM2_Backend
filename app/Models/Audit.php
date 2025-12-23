<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Audit extends Model
{
    use HasFactory;

    protected $fillable = [
        'entity_type',
        'entity_id',
        'action',
        'ancien_valeur',
        'nouvelle_valeur',
        'user_id',
        'timestamp'
    ];

    protected $casts = [
        'ancien_valeur' => 'array',
        'nouvelle_valeur' => 'array',
        'timestamp' => 'datetime'
    ];
}
