<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    use HasFactory;

    protected $fillable = [
        'code_client',
        'nom',
        'prenom',
        'type_client',
        'email',
        'telephone',
        'adresse',
        'documents',
        'facturation_adresse'
    ];

    protected $casts = [
        'documents' => 'array'
    ];
}
