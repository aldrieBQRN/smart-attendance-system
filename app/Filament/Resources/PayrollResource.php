<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PayrollResource\Pages;
use App\Models\Payroll;
use App\Models\Attendance;
use App\Models\Employee;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\Filter;
use Illuminate\Database\Eloquent\Builder;
use Barryvdh\DomPDF\Facade\Pdf;

class PayrollResource extends Resource
{
    protected static ?string $model = Payroll::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationGroup = 'Payroll Management';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Payroll Configuration')
                    ->schema([
                        Forms\Components\Select::make('employee_id')
                            ->relationship('employee', 'last_name')
                            ->getOptionLabelFromRecordUsing(fn($record) => "{$record->last_name}, {$record->first_name}")
                            ->required()
                            ->searchable()
                            ->live(),

                        Forms\Components\DatePicker::make('start_date')
                            ->required()
                            ->live(),

                        // Fixed suffixAction to prevent TypeError
                        Forms\Components\DatePicker::make('end_date')
                            ->required()
                            ->live()
                            ->suffixAction(
                                Forms\Components\Actions\Action::make('calculate_payroll')
                                    ->label('Auto-Calculate')
                                    ->icon('heroicon-m-calculator')
                                    ->color('success')
                                    ->action(function (Get $get, Set $set) {
                                        $empId = $get('employee_id');
                                        $start = $get('start_date');
                                        $end = $get('end_date');

                                        if (!$empId || !$start || !$end) return;

                                        // Query Attendance records
                                        $daysWorked = Attendance::where('employee_id', $empId)
                                            ->whereBetween('date', [$start, $end])
                                            ->whereIn('status', ['Present', 'Late'])
                                            ->count();

                                        $employee = Employee::find($empId);
                                        $dailyRate = $employee->daily_rate ?? 500;

                                        $gross = $daysWorked * $dailyRate;

                                        $set('total_days_worked', $daysWorked);
                                        $set('gross_salary', $gross);
                                        $set('net_salary', $gross);
                                    })
                            ),
                    ])->columns(3),

                Forms\Components\Section::make('Salary Details')
                    ->schema([
                        Forms\Components\TextInput::make('total_days_worked')
                            ->numeric()
                            ->label('Days Worked')
                            ->readonly(),

                        Forms\Components\TextInput::make('gross_salary')
                            ->numeric()
                            ->prefix('₱')
                            ->readonly(),

                        Forms\Components\TextInput::make('net_salary')
                            ->numeric()
                            ->prefix('₱')
                            ->required(),

                        Forms\Components\Select::make('status')
                            ->options([
                                'pending' => 'Pending',
                                'paid' => 'Paid',
                            ])
                            ->default('pending')
                            ->required(),
                    ])->columns(2)
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('employee.last_name')
                    ->label('Employee')
                    ->formatStateUsing(fn($record) => "{$record->employee->last_name}, {$record->employee->first_name}")
                    ->searchable(),

                Tables\Columns\TextColumn::make('start_date')
                    ->date('M d, Y')
                    ->sortable(),

                Tables\Columns\TextColumn::make('end_date')
                    ->date('M d, Y')
                    ->sortable(),

                Tables\Columns\TextColumn::make('total_days_worked')
                    ->label('Days')
                    ->alignCenter(),

                Tables\Columns\TextColumn::make('net_salary')
                    ->money('PHP')
                    ->weight('bold')
                    // Logic: Green text only if 'paid'
                    ->color(fn($state, $record) => $record->status === 'paid' ? 'success' : 'gray')
                    ->summarize(Tables\Columns\Summarizers\Sum::make()->money('PHP')->label('Total')),

                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'pending' => 'warning',
                        'paid' => 'success',
                        default => 'gray',
                    }),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'pending' => 'Pending',
                        'paid' => 'Paid',
                    ]),

                Tables\Filters\SelectFilter::make('employee_id')
                    ->label('Employee')
                    ->relationship('employee', 'last_name')
                    ->searchable(),

                // Null-safe Date Filter
                Tables\Filters\Filter::make('payroll_period')
                    ->form([
                        Forms\Components\DatePicker::make('from'),
                        Forms\Components\DatePicker::make('until'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['from'] ?? null,
                                fn(Builder $query, $date): Builder => $query->whereDate('start_date', '>=', $date),
                            )
                            ->when(
                                $data['until'] ?? null,
                                fn(Builder $query, $date): Builder => $query->whereDate('end_date', '<=', $date),
                            );
                    })
                    ->indicateUsing(function (array $data): array {
                        $indicators = [];
                        if ($data['from'] ?? null) {
                            $indicators[] = 'From ' . \Carbon\Carbon::parse($data['from'])->toFormattedDateString();
                        }
                        if ($data['until'] ?? null) {
                            $indicators[] = 'Until ' . \Carbon\Carbon::parse($data['until'])->toFormattedDateString();
                        }
                        return $indicators;
                    }),
            ])
            ->actions([
                // Single Row "Mark as Paid"
                Tables\Actions\Action::make('markPaid')
                    ->icon('heroicon-o-banknotes')
                    ->color('success')
                    ->tooltip('Mark as Paid')
                    ->visible(fn($record) => $record->status === 'pending')
                    ->requiresConfirmation()
                    ->action(fn($record) => $record->update(['status' => 'paid'])),

                Tables\Actions\Action::make('download_payslip')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->color('info')
                    ->tooltip('Download PDF')
                    ->label('')
                    ->action(function (Payroll $record) {
                        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('payroll.payslip', ['payroll' => $record]);
                        return response()->streamDownload(function () use ($pdf) {
                            echo $pdf->stream();
                        }, "payslip-{$record->employee->last_name}.pdf");
                    }),

                Tables\Actions\EditAction::make()->label('')->tooltip('Edit'),
                Tables\Actions\DeleteAction::make()->label('')->tooltip('Delete'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    // --- NEW BULK ACTION ---
                    Tables\Actions\BulkAction::make('markPaid')
                        ->label('Mark Selected as Paid')
                        ->icon('heroicon-o-check-badge')
                        ->color('success')
                        ->requiresConfirmation()
                        ->action(function (\Illuminate\Database\Eloquent\Collection $records) {
                            // Updates all selected rows at once
                            $records->each->update(['status' => 'paid']);
                        })
                        ->deselectRecordsAfterCompletion(),
                    // -----------------------

                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPayrolls::route('/'),
            'create' => Pages\CreatePayroll::route('/create'),
            'edit' => Pages\EditPayroll::route('/{record}/edit'),
        ];
    }
}
