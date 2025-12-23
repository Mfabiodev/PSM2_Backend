<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServiceItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'description',
        'unite',
        'prix_unit_HT',
        'taxes_applicables',
        'category'
    ];

    protected $casts = [
        'taxes_applicables' => 'array',
        'prix_unit_HT' => 'decimal:2'
    ];
}
