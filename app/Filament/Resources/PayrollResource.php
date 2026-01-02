<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PayrollResource\Pages;
use App\Models\Payroll;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Barryvdh\DomPDF\Facade\Pdf; // 1. Import PDF Facade
use Illuminate\Support\Facades\Blade;

class PayrollResource extends Resource
{
    protected static ?string $model = Payroll::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationGroup = 'Payroll Management';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('employee_id')
                    ->relationship('employee', 'last_name')
                    ->required(),
                Forms\Components\DatePicker::make('start_date')->required(),
                Forms\Components\DatePicker::make('end_date')->required(),
                Forms\Components\TextInput::make('net_salary')
                    ->numeric()
                    ->prefix('₱')
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('employee.last_name')
                    ->label('Employee')
                    ->formatStateUsing(fn($record) => $record->employee->last_name . ', ' . $record->employee->first_name)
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

                Tables\Columns\TextColumn::make('gross_salary')
                    ->money('PHP'),

                Tables\Columns\TextColumn::make('net_salary')
                    ->money('PHP')
                    ->weight('bold')
                    ->color('success'),

                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'pending' => 'warning',
                        'paid' => 'success',
                        default => 'gray',
                    }),
            ])
            ->actions([
                // 2. The PDF Download Action
                Tables\Actions\Action::make('download_payslip')
                    ->label('PDF')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->color('info')
                    ->action(function (Payroll $record) {
                        // Load the view and pass the payroll record
                        $pdf = Pdf::loadView('payroll.payslip', ['payroll' => $record]);

                        // Stream the download to the browser
                        return response()->streamDownload(function () use ($pdf) {
                            echo $pdf->stream();
                        }, "payslip-{$record->employee->last_name}.pdf");
                    }),

                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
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
