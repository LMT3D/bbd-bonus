<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\CompanyQuarter;
use App\Models\EmployeeQuarter;
use App\Models\BonusMultiplierTier;

class EmployeeDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $currentYear = date('Y');
        
        $quarters = CompanyQuarter::where('year', $currentYear)
            ->orderBy('quarter')
            ->get();
            
        $employeeQuarters = EmployeeQuarter::where('user_id', $user->id)
            ->whereHas('companyQuarter', function ($query) use ($currentYear) {
                $query->where('year', $currentYear);
            })
            ->with('companyQuarter')
            ->get()
            ->keyBy('company_quarter_id');
            
        $multiplierTiers = BonusMultiplierTier::orderBy('profit_level', 'desc')->get();
        
        return view('employee.dashboard', compact('user', 'quarters', 'employeeQuarters', 'multiplierTiers'));
    }
    
    public function exportStatement()
    {
        $user = Auth::user();
        $currentYear = date('Y');
        
        $quarters = CompanyQuarter::where('year', $currentYear)
            ->orderBy('quarter')
            ->get();
            
        $employeeQuarters = EmployeeQuarter::where('user_id', $user->id)
            ->whereHas('companyQuarter', function ($query) use ($currentYear) {
                $query->where('year', $currentYear);
            })
            ->with('companyQuarter')
            ->get()
            ->keyBy('company_quarter_id');
            
        $multiplierTiers = BonusMultiplierTier::orderBy('profit_level', 'desc')->get();
        
        return view('employee.export', compact('user', 'quarters', 'employeeQuarters', 'multiplierTiers'));
    }
}