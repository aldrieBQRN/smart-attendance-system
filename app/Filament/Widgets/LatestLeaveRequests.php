<?php

namespace App\Filament\Widgets;

use App\Models\LeaveRequest;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class LatestLeaveRequests extends BaseWidget
{
    protected int | string | array $columnSpan = 'full'; // Make it wide

    protected static ?int $sort = 9;

    public function table(Table $table): Table
    {
        return $table
            ->query(
                LeaveRequest::with('employee')
                    ->where('status', 'pending')
                    ->latest()
                    ->take(5) // Only show top 5
            )
            ->columns([
                Tables\Columns\TextColumn::make('employee.last_name')
                    ->label('Employee')
                    ->formatStateUsing(fn($record) => $record->employee->first_name . ' ' . $record->employee->last_name)
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('leave_type')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'sick' => 'danger',
                        'vacation' => 'success',
                        'emergency' => 'warning',
                        default => 'gray',
                    }),

                Tables\Columns\TextColumn::make('starts_at')->date(),
                Tables\Columns\TextColumn::make('ends_at')->date(),

                Tables\Columns\TextColumn::make('reason')
                    ->limit(30)
                    ->tooltip(fn($record) => $record->reason),
            ])
            ->actions([
                // Add a link to the full Leave Request page
                Tables\Actions\Action::make('review')
                    ->label('Review')
                    ->icon('heroicon-m-eye')
                    ->url(fn(LeaveRequest $record) => route('filament.admin.resources.leave-requests.edit', $record)),
            ]);
    }
}
