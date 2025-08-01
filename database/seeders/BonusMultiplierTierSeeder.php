<?php

namespace Database\Seeders;

use App\Models\BonusMultiplierTier;
use Illuminate\Database\Seeder;

class BonusMultiplierTierSeeder extends Seeder
{
    public function run(): void
    {
        $tiers = [
            ['profit_level' => 1300000, 'multiplier' => 6.0],
            ['profit_level' => 1250000, 'multiplier' => 5.5],
            ['profit_level' => 1200000, 'multiplier' => 5.0],
            ['profit_level' => 1150000, 'multiplier' => 4.5],
            ['profit_level' => 1100000, 'multiplier' => 4.0],
            ['profit_level' => 1050000, 'multiplier' => 3.5],
            ['profit_level' => 1000000, 'multiplier' => 3.0],
            ['profit_level' => 950000, 'multiplier' => 2.5],
            ['profit_level' => 900000, 'multiplier' => 2.0],
            ['profit_level' => 850000, 'multiplier' => 1.5],
            ['profit_level' => 800000, 'multiplier' => 1.0],
            ['profit_level' => 750000, 'multiplier' => 0.5],
        ];

        foreach ($tiers as $tier) {
            BonusMultiplierTier::create($tier);
        }
    }
}