<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BonusMultiplierTier extends Model
{
    use HasFactory;

    protected $fillable = [
        'profit_level',
        'multiplier',
    ];

    protected $casts = [
        'profit_level' => 'decimal:2',
        'multiplier' => 'decimal:1',
    ];
}