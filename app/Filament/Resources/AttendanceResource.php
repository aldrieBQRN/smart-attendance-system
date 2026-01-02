<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AttendanceResource\Pages;
use App\Filament\Resources\AttendanceResource\RelationManagers;
use App\Models\Attendance;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class AttendanceResource extends Resource
{
    protected static ?string $model = Attendance::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                //
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                // Shows the employee name from the relationship
                Tables\Columns\TextColumn::make('employee.first_name')
                    ->label('Employee')
                    ->sortable()
                    ->searchable(),

                // Matches your 'date' column in DB
                Tables\Columns\TextColumn::make('date')
                    ->date()
                    ->sortable(),

                // Matches your 'time_in' column
                Tables\Columns\TextColumn::make('time_in')
                    ->time('h:i A')
                    ->label('Time In'),

                // Matches your 'time_out' column
                Tables\Columns\TextColumn::make('time_out')
                    ->time('h:i A')
                    ->label('Time Out'),

                // Added Badge for visual "Late" tracking
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'Present' => 'success',
                        'Late' => 'warning',
                        'Absent' => 'danger',
                        default => 'gray',
                    })
                    ->sortable(),
            ])
            ->filters([
                // The new filter we discussed for punctuality checks
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'Present' => 'Present',
                        'Late' => 'Late',
                        'Absent' => 'Absent',
                    ])
                    ->label('Filter by Punctuality'),
            ])
            ->actions([
                // These will now redirect to the list after saving
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListAttendances::route('/'),
            'create' => Pages\CreateAttendance::route('/create'),
            'edit' => Pages\EditAttendance::route('/{record}/edit'),
        ];
    }
}
