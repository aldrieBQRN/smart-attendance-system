<?php

namespace App\Filament\Resources\PayrollResource\Pages;

use App\Filament\Resources\PayrollResource;
use App\Services\PayrollService;
use Filament\Actions;
use Filament\Forms\Components\DatePicker;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;
use App\Exports\PayrollExport;
use Maatwebsite\Excel\Facades\Excel;

class ListPayrolls extends ListRecords
{
    protected static string $resource = PayrollResource::class;

    // getHeaderWidgets() is REMOVED. No more stats widget at the top.

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('generate_payroll')
                ->label('Run Payroll')
                ->icon('heroicon-o-currency-dollar')
                ->color('success')
                ->form([
                    DatePicker::make('start_date')->required(),
                    DatePicker::make('end_date')->required(),
                ])
                ->action(function (array $data) {
                    $service = new \App\Services\PayrollService();
                    $count = $service->generate($data['start_date'], $data['end_date']);

                    Notification::make()
                        ->title("Success")
                        ->body("Generated payroll for {$count} employees.")
                        ->success()
                        ->send();
                }),

            Actions\Action::make('export_excel')
                ->label('Export to Excel')
                ->icon('heroicon-o-table-cells')
                ->color('info')
                ->form([
                    DatePicker::make('start_date')->required(),
                    DatePicker::make('end_date')->required(),
                ])
                ->action(function (array $data) {
                    return Excel::download(
                        new PayrollExport($data['start_date'], $data['end_date']),
                        "payroll_report_{$data['start_date']}.xlsx"
                    );
                }),

            Actions\CreateAction::make()
                ->label('New payroll'),
        ];
    }
}
