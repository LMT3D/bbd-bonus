<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CompanyQuarter extends Model
{
    use HasFactory;

    protected $fillable = [
        'year',
        'quarter',
        'revenue',
        'gross_profit',
    ];

    protected $casts = [
        'revenue' => 'decimal:2',
        'gross_profit' => 'decimal:2',
        'margin_percentage' => 'decimal:2',
    ];

    public function employeeQuarters()
    {
        return $this->hasMany(EmployeeQuarter::class);
    }

    public function getNameAttribute()
    {
        return "{$this->quarter} {$this->year}";
    }

    public function calculateBonusMultiplier()
    {
        $tier = BonusMultiplierTier::where('profit_level', '<=', $this->gross_profit)
            ->orderBy('profit_level', 'desc')
            ->first();

        return $tier ? $tier->multiplier : 0;
    }
}