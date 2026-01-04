<?php

namespace App\Filament\Widgets;

use App\Models\LeaveRequest;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class LeaveTypeChart extends ChartWidget
{
    protected static ?string $heading = 'Leave Request Distribution';
    protected static ?int $sort = 6;
    protected int | string | array $columnSpan = 1;
    protected function getData(): array
    {
        // Query grouping by 'type' (Vacation, Sick, etc.)
        $data = LeaveRequest::select('type', DB::raw('count(*) as total'))
            ->where('status', 'approved')
            ->groupBy('type')
            ->get();

        return [
            'datasets' => [
                [
                    'label' => 'Requests',
                    'data' => $data->pluck('total'),
                    'backgroundColor' => [
                        'rgba(245, 158, 11, 0.7)', // Amber
                        'rgba(239, 68, 68, 0.7)',  // Red
                        'rgba(59, 130, 246, 0.7)', // Blue
                        'rgba(139, 92, 246, 0.7)', // Purple
                        'rgba(16, 185, 129, 0.7)', // Green
                    ],
                    // Polar Area charts usually look better with a slight transparency
                ],
            ],
            'labels' => $data->pluck('type')->map(fn($type) => ucfirst($type)),
        ];
    }

    protected function getType(): string
    {
        return 'polarArea'; // Changed from 'pie' to 'polarArea'
    }
}
