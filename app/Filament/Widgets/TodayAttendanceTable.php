<?php

namespace App\Filament\Widgets;

use App\Models\Attendance;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Carbon\Carbon;

class TodayAttendanceTable extends BaseWidget
{
    // Heading for the widget
    protected static ?string $heading = 'Who is in today?';

    // Sort = 2 puts it below the top stats
    protected static ?int $sort = 2;

    // IMPORTANT: No columnSpan = 'full'.
    // This allows it to take up only HALF the screen (the left side).

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Attendance::with('employee')
                    ->whereDate('date', Carbon::today())
                    ->latest('time_in') // Show latest arrivals first
            )
            ->columns([
                Tables\Columns\TextColumn::make('employee.last_name')
                    ->label('Employee')
                    ->formatStateUsing(fn($record) => $record->employee->first_name . ' ' . $record->employee->last_name)
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('time_in')
                    ->time('h:i A')
                    ->label('Time In'),

                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'Present' => 'success',
                        'Late' => 'warning',
                        default => 'gray',
                    }),
            ])
            ->paginated(false) // Keep it compact, just a list
            ->defaultPaginationPageOption(5);
    }
}
