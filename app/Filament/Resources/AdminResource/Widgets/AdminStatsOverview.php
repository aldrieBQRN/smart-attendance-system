<?php

namespace App\Filament\Widgets;

use App\Models\Attendance;
use App\Models\LeaveRequest;
use App\Models\Payroll;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Carbon\Carbon;

class AdminStatsOverview extends BaseWidget
{
    // FIX: Force this widget to be #1 at the very top
    protected static ?int $sort = 1;

    protected static ?string $pollingInterval = '15s';

    protected function getStats(): array
    {
        // 1. GENERATE 7-DAY TREND DATA
        $attendanceTrend = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $count = Attendance::whereDate('date', $date)
                ->where('status', 'Present')
                ->count();
            $attendanceTrend[] = $count;
        }

        // 2. Current Counts
        $presentToday = Attendance::whereDate('date', Carbon::today())
            ->where('status', 'Present')
            ->count();

        $lateToday = Attendance::whereDate('date', Carbon::today())
            ->where('status', 'Late')
            ->count();

        $pendingLeaves = LeaveRequest::where('status', 'pending')->count();

        $currentPayrollCost = Payroll::whereMonth('start_date', Carbon::now()->month)
            ->where('status', 'paid')
            ->sum('net_salary');

        return [
            Stat::make('Attendance Trend', $presentToday . ' Present Today')
                ->description($lateToday . ' arrived late')
                ->descriptionIcon('heroicon-m-user-group')
                ->chart($attendanceTrend)
                ->color($presentToday >= ($attendanceTrend[5] ?? 0) ? 'success' : 'warning'),

            Stat::make('Pending Leaves', $pendingLeaves)
                ->description('Requires approval')
                ->descriptionIcon('heroicon-m-calendar-days')
                ->color($pendingLeaves > 0 ? 'danger' : 'gray'),

            Stat::make('Payroll This Month', '₱' . number_format($currentPayrollCost, 2))
                ->description('Total Paid Out')
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('info'),
        ];
    }
}
