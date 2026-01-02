<?php

namespace App\Filament\Resources\AttendanceResource\Pages;

use App\Filament\Resources\AttendanceResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use App\Exports\AttendanceExport;
use Maatwebsite\Excel\Facades\Excel;
use Filament\Actions\Action;

class ListAttendances extends ListRecords
{
    protected static string $resource = AttendanceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('export')
                ->label('Download Monthly Report')
                ->icon('heroicon-o-document-arrow-down')
                ->color('success')
                ->action(fn() => Excel::download(new AttendanceExport, 'attendance-report.xlsx')),
        ];
    }
}
