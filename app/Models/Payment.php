<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'reservation_id',
        'montant',
        'devise',
        'mode',
        'reference_transaction',
        'date',
        'partiel_ou_total',
        'commentaire',
        'created_by'
    ];

    protected $casts = [
        'montant' => 'decimal:2',
        'date' => 'date'
    ];
}
