<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\CompanyQuarter;
use App\Models\EmployeeQuarter;

class TestDataSeeder extends Seeder
{
    public function run(): void
    {
        // Create test employees
        $employees = [
            ['name' => 'John Smith', 'email' => 'john@example.com', 'annual_salary' => 30000],
            ['name' => 'Jane Doe', 'email' => 'jane@example.com', 'annual_salary' => 35000],
            ['name' => 'Bob Wilson', 'email' => 'bob@example.com', 'annual_salary' => 28000],
        ];
        
        foreach ($employees as $emp) {
            User::create([
                'name' => $emp['name'],
                'email' => $emp['email'],
                'password' => bcrypt('password'),
                'role' => 'employee',
                'annual_salary' => $emp['annual_salary'],
            ]);
        }
        
        // Create company quarters for current year
        $year = date('Y');
        $quartersData = [
            ['quarter' => 'Q1', 'revenue' => 1891412.5, 'gross_profit' => 880853.6],
            ['quarter' => 'Q2', 'revenue' => 1725941.88, 'gross_profit' => 809432.71],
            ['quarter' => 'Q3', 'revenue' => 1650000, 'gross_profit' => 950000],
            ['quarter' => 'Q4', 'revenue' => 0, 'gross_profit' => 0],
        ];
        
        foreach ($quartersData as $qData) {
            CompanyQuarter::create([
                'year' => $year,
                'quarter' => $qData['quarter'],
                'revenue' => $qData['revenue'],
                'gross_profit' => $qData['gross_profit'],
            ]);
        }
    }
}