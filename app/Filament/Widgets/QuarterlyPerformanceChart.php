<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;
use App\Models\CompanyQuarter;

class QuarterlyPerformanceChart extends ChartWidget
{
    protected static ?string $heading = 'Quarterly Performance';

    protected function getData(): array
    {
        $quarters = CompanyQuarter::where('year', date('Y'))
            ->orderBy('quarter')
            ->get();

        return [
            'datasets' => [
                [
                    'label' => 'Revenue',
                    'data' => $quarters->pluck('revenue')->toArray(),
                ],
                [
                    'label' => 'Gross Profit',
                    'data' => $quarters->pluck('gross_profit')->toArray(),
                ],
            ],
            'labels' => $quarters->pluck('quarter')->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}