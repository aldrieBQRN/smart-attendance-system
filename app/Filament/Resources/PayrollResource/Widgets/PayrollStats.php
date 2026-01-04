<?php

namespace App\Filament\Resources\PayrollResource\Widgets;

use App\Filament\Resources\PayrollResource\Pages\ListPayrolls;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Filament\Widgets\Concerns\InteractsWithPageTable;

class PayrollStats extends BaseWidget
{
    // This trait handles the filters automatically.
    // We DO NOT need to define $tableFilters or mount() manually.
    use InteractsWithPageTable;

    // FIX: Disable polling to prevent the widget from checking the table before it's ready.
    // This often fixes the "Cannot assign null" error.
    protected static ?string $pollingInterval = null;

    protected function getTablePage(): string
    {
        return ListPayrolls::class;
    }

    protected function getStats(): array
    {
        // Get the query from the List page
        $query = $this->getPageTableQuery();

        // Safety check: If the query is not ready, show nothing.
        if (! $query) {
            return [];
        }

        // Use clone() to ensure we don't break the main table query
        return [
            Stat::make('Filtered Payout', '₱' . number_format($query->clone()->where('status', 'pending')->sum('net_salary'), 2))
                ->description('Pending amount')
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('warning'),

            Stat::make('Filtered Paid', '₱' . number_format($query->clone()->where('status', 'paid')->sum('net_salary'), 2))
                ->description('Paid amount')
                ->descriptionIcon('heroicon-m-check-badge')
                ->color('success'),

            Stat::make('Records Count', $query->clone()->count())
                ->description('Visible records')
                ->descriptionIcon('heroicon-m-user-group')
                ->color('info'),
        ];
    }
}
