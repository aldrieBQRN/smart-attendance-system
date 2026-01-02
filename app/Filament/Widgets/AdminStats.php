<?php

namespace App\Filament\Widgets;

use App\Models\Employee;
use App\Models\Attendance;
use App\Models\Payroll;
use Filament\Support\Enums\IconPosition;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Carbon\Carbon;

class AdminStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total Employees', Employee::count())
                ->description('Active workforce')
                ->descriptionIcon('heroicon-m-users', IconPosition::Before)
                ->color('info'),

            Stat::make('Today\'s Attendance', Attendance::whereDate('date', Carbon::today())->count())
                ->description('Total scans today')
                ->descriptionIcon('heroicon-m-check-badge', IconPosition::Before)
                ->color('success'),

            Stat::make('Monthly Payroll', '₱' . number_format(Payroll::whereMonth('created_at', Carbon::now()->month)->sum('net_salary'), 2))
                ->description('Total disbursed this month')
                ->descriptionIcon('heroicon-m-banknotes', IconPosition::Before)
                ->color('warning'),
        ];
    }
}
