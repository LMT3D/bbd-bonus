<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\CompanyQuarter;
use App\Models\User;
use App\Models\EmployeeQuarter;

class CalculateQuarterlyBonuses extends Command
{
    protected $signature = 'bonuses:calculate {year?} {quarter?}';
    protected $description = 'Calculate bonuses for all employees for a specific quarter';

    public function handle()
    {
        $year = $this->argument('year') ?? date('Y');
        $quarter = $this->argument('quarter') ?? 'Q' . ceil(date('n') / 3);
        
        $companyQuarter = CompanyQuarter::where('year', $year)
            ->where('quarter', $quarter)
            ->first();
            
        if (!$companyQuarter) {
            $this->error("No company quarter found for {$quarter} {$year}");
            return;
        }
        
        $employees = User::where('role', 'employee')->where('is_active', true)->get();
        
        foreach ($employees as $employee) {
            $employeeQuarter = EmployeeQuarter::firstOrCreate([
                'user_id' => $employee->id,
                'company_quarter_id' => $companyQuarter->id,
            ]);
            
            $employeeQuarter->calculateBonus();
            $this->info("Calculated bonus for {$employee->name}: £{$employeeQuarter->quarterly_bonus}");
        }
        
        $this->info("Bonus calculations complete for {$quarter} {$year}");
    }
}