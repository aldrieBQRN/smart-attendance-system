<?php

namespace App\Filament\Widgets;

use App\Models\Attendance;
use Filament\Widgets\ChartWidget;
use Carbon\Carbon;

class AttendancePerformanceChart extends ChartWidget
{
    protected static ?string $heading = 'Reliability This Month';

    // Sort order: Displays last
    protected static ?int $sort = 8;
    protected function getData(): array
    {
        $currentMonth = Carbon::now()->month;

        // 1. Count 'Present'
        $present = Attendance::whereMonth('date', $currentMonth)
            ->where('status', 'Present')
            ->count();

        // 2. Count 'Late'
        $late = Attendance::whereMonth('date', $currentMonth)
            ->where('status', 'Late')
            ->count();

        // 3. Count 'Absent' (Assuming you have this status in your DB)
        // If not, you can remove this part or calculate it based on (Total Employees * Work Days) - (Present + Late)
        $absent = Attendance::whereMonth('date', $currentMonth)
            ->where('status', 'Absent')
            ->count();

        return [
            'datasets' => [
                [
                    'label' => 'Days Count',
                    'data' => [$present, $late, $absent],
                    'backgroundColor' => [
                        '#10B981', // Green (On Time)
                        '#F59E0B', // Orange (Late)
                        '#EF4444', // Red (Absent)
                    ],
                    'borderColor' => 'transparent',
                    'barThickness' => 40, // Adjusts width of the bars
                    'borderRadius' => 5,
                ],
            ],
            'labels' => ['On Time', 'Late', 'Absent'],
        ];
    }

    protected function getType(): string
    {
        return 'bar'; // Changed from 'doughnut' to 'bar'
    }
}
