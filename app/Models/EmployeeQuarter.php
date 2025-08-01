<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeeQuarter extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'company_quarter_id',
        'personal_score',
        'leadership_bonus',
        'sales_commission',
        'bonus_multiplier',
        'bonus_percentage',
        'quarterly_bonus',
    ];

    protected $casts = [
        'personal_score' => 'decimal:1',
        'leadership_bonus' => 'decimal:2',
        'sales_commission' => 'decimal:2',
        'bonus_multiplier' => 'decimal:1',
        'bonus_percentage' => 'decimal:2',
        'quarterly_bonus' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function companyQuarter()
    {
        return $this->belongsTo(CompanyQuarter::class);
    }

    public function calculateBonus()
    {
        $this->bonus_multiplier = $this->companyQuarter->calculateBonusMultiplier();
        $this->bonus_percentage = $this->bonus_multiplier * $this->personal_score;
        
        $quarterlySalary = $this->user->annual_salary / 4;
        $this->quarterly_bonus = $quarterlySalary * ($this->bonus_percentage / 100);
        
        $this->save();
    }
}