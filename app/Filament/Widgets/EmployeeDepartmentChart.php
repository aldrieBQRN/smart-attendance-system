<?php

namespace App\Filament\Widgets;

use App\Models\Employee;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class EmployeeDepartmentChart extends ChartWidget
{
    protected static ?string $heading = 'Employees by Department';

    protected static ?int $sort = 5;


    protected function getData(): array
    {
        // Count employees per department
        $data = Employee::select('department', DB::raw('count(*) as total'))
            ->groupBy('department')
            ->get();

        return [
            'datasets' => [
                [
                    'label' => 'Employees',
                    'data' => $data->pluck('total'),
                    'backgroundColor' => [
                        '#3B82F6', // Blue
                        '#10B981', // Green
                        '#F59E0B', // Orange
                        '#EF4444', // Red
                        '#8B5CF6', // Purple
                    ],
                ],
            ],
            'labels' => $data->pluck('department'),
        ];
    }

    protected function getType(): string
    {
        return 'doughnut'; // or 'pie'
    }
}
