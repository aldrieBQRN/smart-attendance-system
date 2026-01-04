<?php

namespace App\Filament\Widgets;

use App\Models\Attendance;
use Filament\Widgets\ChartWidget;
use Carbon\Carbon;
use Filament\Support\Colors\Color;

class MonthlyAttendanceChart extends ChartWidget
{
    protected static ?string $heading = 'Attendance This Month';

    protected static ?int $sort = 4;

    // This ensures the chart takes up the full width of the dashboard
    protected int | string | array $columnSpan = 'full';

    protected function getData(): array
    {
        // Get all days in the current month
        $start = Carbon::now()->startOfMonth();
        $end = Carbon::now()->endOfMonth();

        $days = [];
        $onTimeData = [];
        $lateData = [];

        // Loop through each day of the month
        for ($date = $start->copy(); $date->lte($end); $date->addDay()) {
            $days[] = $date->format('M d'); // Label: "Jan 01"

            // Count "Present" (On Time)
            $onTimeData[] = Attendance::whereDate('date', $date)
                ->where('status', 'Present')
                ->count();

            // Count "Late"
            $lateData[] = Attendance::whereDate('date', $date)
                ->where('status', 'Late')
                ->count();
        }

        return [
            'datasets' => [
                [
                    'label' => 'On Time',
                    'data' => $onTimeData,
                    'borderColor' => '#10B981', // Emerald Green
                    'backgroundColor' => 'rgba(16, 185, 129, 0.1)',
                    'fill' => true,
                ],
                [
                    'label' => 'Late',
                    'data' => $lateData,
                    'borderColor' => '#F59E0B', // Amber/Orange
                    'backgroundColor' => 'rgba(245, 158, 11, 0.1)',
                    'fill' => true,
                ],
            ],
            'labels' => $days,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
