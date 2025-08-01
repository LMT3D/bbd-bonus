<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bonus Statement - {{ $user->name }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .card {
            background-color: white;
            border-radius: 0.75rem;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        }
    </style>
</head>
<body class="bg-gray-100 p-4 sm:p-6 lg:p-8">
    <div class="max-w-6xl mx-auto">

        <!-- Copy the dashboard content here but without the export button -->
        <!-- This will be the standalone HTML that gets downloaded -->

        <div class="max-w-6xl mx-auto">
            <div class="bg-white p-8 rounded-xl shadow-lg">
                <!-- Header -->
                <header class="mb-8 flex justify-between items-start">
                    <div>
                        <h1 class="text-4xl font-bold text-gray-800">SuccessByDesign</h1>
                        <p class="text-xl text-gray-500">Quarterly Bonus Statement</p>
                    </div>
                </header>
                
                <!-- Employee Details -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8 border-b pb-6">
                    <div>
                        <p class="block text-sm font-medium text-gray-500">Employee Name</p>
                        <p class="text-lg font-semibold text-gray-800 mt-1">{{ $user->name }}</p>
                    </div>
                    <div>
                        <p class="block text-sm font-medium text-gray-500">Current Quarter</p>
                        <p class="text-lg font-semibold text-gray-800 mt-1">Q{{ ceil(date('n') / 3) }} {{ date('Y') }}</p>
                    </div>
                    <div>
                        <p class="block text-sm font-medium text-gray-500">Annual Salary</p>
                        <p class="text-lg font-semibold text-gray-800 mt-1">£{{ number_format($user->annual_salary, 0) }}</p>
                    </div>
                </div>
                
                <!-- Quarterly Performance Table -->
                <div class="mb-8">
                    <h3 class="text-xl font-semibold text-gray-700 mb-4">Yearly Performance Breakdown</h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full bg-white border border-gray-200 rounded-lg">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-3 text-left">Quarter</th>
                                    <th class="px-4 py-3 text-right">Revenue</th>
                                    <th class="px-4 py-3 text-right">Order Book GP</th>
                                    <th class="px-4 py-3 text-center">Margin %</th>
                                    <th class="px-4 py-3 text-center">Bonus Multiplier</th>
                                    <th class="px-4 py-3 text-center">Personal Score</th>
                                    <th class="px-4 py-3 text-center">Final Bonus Score %</th>
                                    <th class="px-4 py-3 text-right">Quarterly Bonus Earned</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @php
                                    $ytdRevenue = 0;
                                    $ytdGP = 0;
                                    $ytdBonus = 0;
                                    $ytdLeadership = 0;
                                    $ytdCommission = 0;
                                @endphp
                                @foreach($quarters as $quarter)
                                    @php
                                        $employeeQuarter = $employeeQuarters->get($quarter->id);
                                        $ytdRevenue += $quarter->revenue;
                                        $ytdGP += $quarter->gross_profit;
                                        if($employeeQuarter) {
                                            $ytdBonus += $employeeQuarter->quarterly_bonus;
                                            $ytdLeadership += $employeeQuarter->leadership_bonus;
                                            $ytdCommission += $employeeQuarter->sales_commission;
                                        }
                                    @endphp
                                    <tr class="{{ $quarter->quarter == 'Q'.ceil(date('n') / 3) ? 'bg-indigo-50' : '' }}">
                                        <td class="px-4 py-2">{{ $quarter->quarter }}</td>
                                        <td class="px-4 py-2 text-right">£{{ number_format($quarter->revenue, 0) }}</td>
                                        <td class="px-4 py-2 text-right">£{{ number_format($quarter->gross_profit, 0) }}</td>
                                        <td class="px-4 py-2 text-center">{{ number_format($quarter->margin_percentage, 1) }}%</td>
                                        <td class="px-4 py-2 text-center">
                                            {{ $employeeQuarter ? number_format($employeeQuarter->bonus_multiplier, 1) : '0.0' }}
                                        </td>
                                        <td class="px-4 py-2 text-center">
                                            {{ $employeeQuarter ? number_format($employeeQuarter->personal_score, 1) : '0.0' }}
                                        </td>
                                        <td class="px-4 py-2 text-center text-indigo-600 font-medium">
                                            {{ $employeeQuarter ? number_format($employeeQuarter->bonus_percentage, 2) : '0.00' }}%
                                        </td>
                                        <td class="px-4 py-2 text-right font-semibold">
                                            £{{ $employeeQuarter ? number_format($employeeQuarter->quarterly_bonus, 2) : '0.00' }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot class="bg-gray-50 border-t-2 border-gray-300">
                                <tr class="font-bold text-gray-800">
                                    <td class="px-4 py-3">YTD Total</td>
                                    <td class="px-4 py-3 text-right">£{{ number_format($ytdRevenue, 0) }}</td>
                                    <td class="px-4 py-3 text-right">£{{ number_format($ytdGP, 0) }}</td>
                                    <td class="px-4 py-3 text-center">
                                        {{ $ytdRevenue > 0 ? number_format(($ytdGP / $ytdRevenue) * 100, 1) : '0.0' }}%
                                    </td>
                                    <td class="px-4 py-3 text-center">-</td>
                                    <td class="px-4 py-3 text-center">-</td>
                                    <td class="px-4 py-3 text-center">-</td>
                                    <td class="px-4 py-3 text-right">£{{ number_format($ytdBonus, 2) }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
                
                <!-- Bonus Summary -->
                <div class="card p-6 bg-indigo-50 border-l-4 border-indigo-500 space-y-4">
                    <h3 class="text-xl font-semibold text-gray-700 mb-4">Bonus Payout Summary</h3>
                    
                    <div>
                        <h4 class="text-lg font-semibold text-gray-800 mb-2">Year-to-Date Summary</h4>
                        <div class="space-y-1 text-gray-600">
                            <div class="flex justify-between">
                                <span>SBD Bonus Paid YTD (50%)</span>
                                <span>£{{ number_format($ytdBonus / 2, 2) }}</span>
                            </div>
                            <div class="flex justify-between text-blue-700 font-medium">
                                <span>SBD Annual Bonus Accrued</span>
                                <span>£{{ number_format($ytdBonus / 2, 2) }}</span>
                            </div>
                            @if($ytdLeadership > 0)
                            <div class="flex justify-between">
                                <span>Leadership Bonus YTD</span>
                                <span>£{{ number_format($ytdLeadership, 2) }}</span>
                            </div>
                            @endif
                            @if($ytdCommission > 0)
                            <div class="flex justify-between">
                                <span>Sales Commission YTD</span>
                                <span>£{{ number_format($ytdCommission, 2) }}</span>
                            </div>
                            @endif
                        </div>
                        <div class="flex justify-between font-bold text-gray-900 text-xl border-t mt-2 pt-2">
                            <span>Total Earned YTD (All Bonuses)</span>
                            <span>£{{ number_format($ytdBonus + $ytdLeadership + $ytdCommission, 2) }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>


    </div>
</body>
</html>