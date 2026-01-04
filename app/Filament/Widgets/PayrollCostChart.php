<?php

namespace App\Filament\Widgets;

use App\Models\Payroll;
use Filament\Widgets\ChartWidget;
use Carbon\Carbon;

class PayrollCostChart extends ChartWidget
{
    protected static ?string $heading = 'Monthly Payroll Cost (Yearly View)';

    // Sort order: Place it after the department chart
    protected static ?int $sort = 6;

    protected function getData(): array
    {
        // 1. Prepare data holders
        $months = [];
        $totals = [];

        // 2. Loop through months (Jan to Dec of current year)
        for ($m = 1; $m <= 12; $m++) {
            // Create a date for the month
            $date = Carbon::create(null, $m, 1);
            $months[] = $date->format('M'); // Label: "Jan", "Feb"

            // 3. Sum up paid salaries for this month
            $totals[] = Payroll::whereYear('end_date', Carbon::now()->year)
                ->whereMonth('end_date', $m)
                ->where('status', 'paid')
                ->sum('net_salary');
        }

        return [
            'datasets' => [
                [
                    'label' => 'Total Payout (₱)',
                    'data' => $totals,
                    'backgroundColor' => '#3B82F6', // Blue bars
                    'borderColor' => '#1D4ED8',
                    'borderWidth' => 1,
                ],
            ],
            'labels' => $months,
        ];
    }

    protected function getType(): string
    {
        return 'bar'; // Bar chart is best for comparing money
    }
}
