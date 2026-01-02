<?php

namespace App\Filament\Resources;

use App\Filament\Resources\EmployeeResource\Pages;
use App\Models\Employee;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\HtmlString;
use Filament\Tables\Actions\Action;
use Illuminate\Support\Str; // 1. Import Str for string manipulation

class EmployeeResource extends Resource
{
    protected static ?string $model = Employee::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-group';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([

                // --- SECTION 1: PERSONAL INFORMATION ---
                Forms\Components\Section::make('Personal Information')
                    ->description('Identity and contact details')
                    ->icon('heroicon-o-user')
                    ->schema([
                        // IMPROVEMENT 1: CRASH-PROOF ID GENERATION
                        Forms\Components\TextInput::make('employee_code')
                            ->default(function () {
                                try {
                                    $lastEmployee = Employee::latest('id')->first();

                                    if (!$lastEmployee) {
                                        return 'EMP-0001';
                                    }

                                    // Check if it follows the standard format "EMP-xxxx"
                                    if (!str_starts_with($lastEmployee->employee_code, 'EMP-')) {
                                        // Fallback if data is messy: Use Timestamp
                                        return 'EMP-' . time();
                                    }

                                    $lastNumber = intval(Str::after($lastEmployee->employee_code, 'EMP-'));
                                    return 'EMP-' . str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
                                } catch (\Exception $e) {
                                    // Ultimate Fallback: If anything crashes, generate a safe random code
                                    return 'EMP-' . mt_rand(1000, 9999);
                                }
                            })
                            ->disabled()
                            ->dehydrated()
                            ->required()
                            ->unique(ignoreRecord: true), // Filament handles the "Already Taken" error automatically

                        Forms\Components\TextInput::make('first_name')->required(),
                        Forms\Components\TextInput::make('last_name')->required(),

                        // IMPROVEMENT 2: CUSTOM VALIDATION MESSAGE
                        Forms\Components\TextInput::make('email')
                            ->email()
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->validationMessages([
                                'unique' => 'This email is already registered to another active employee.',
                            ]),

                        // IMPROVEMENT 3: PHONE NUMBER MASKING
                        Forms\Components\TextInput::make('phone_number')
                            ->tel()
                            ->prefix('+63')
                            ->maxLength(10) // Limit length
                            ->numeric() // Numbers only
                            ->placeholder('9xxxxxxxxx'), // Guide for user

                        Forms\Components\DatePicker::make('date_of_birth')
                            ->native(false)
                            ->maxDate(now()->subYears(18)), // Validation: Must be at least 18 years old

                        Forms\Components\Select::make('gender')
                            ->options([
                                'Male' => 'Male',
                                'Female' => 'Female',
                            ]),

                        Forms\Components\Select::make('civil_status')
                            ->options([
                                'Single' => 'Single',
                                'Married' => 'Married',
                                'Widowed' => 'Widowed',
                                'Legally Separated' => 'Legally Separated',
                            ]),

                        Forms\Components\Textarea::make('address')
                            ->rows(3)
                            ->columnSpanFull(),
                    ])->columns(3),

                // --- SECTION 2: JOB DETAILS ---
                Forms\Components\Section::make('Job Details')
                    ->schema([
                        Forms\Components\TextInput::make('department')->required(), // Added Required
                        Forms\Components\TextInput::make('position')->required(),   // Added Required
                        Forms\Components\DatePicker::make('date_hired')
                            ->required()
                            ->native(false),
                        Forms\Components\Select::make('employment_status')
                            ->options([
                                'regular' => 'Regular',
                                'probationary' => 'Probationary',
                                'contractual' => 'Contractual',
                            ])->required(),
                        Forms\Components\TextInput::make('basic_salary')
                            ->numeric()
                            ->prefix('₱')
                            ->minValue(0), // Prevent negative salary

                        Forms\Components\FileUpload::make('profile_photo_path')
                            ->image()
                            ->avatar()
                            ->disk('public')
                            ->directory('profile-photos')
                            ->visibility('public')
                            ->maxSize(5120) // Limit to 5MB to prevent server errors
                            ->columnSpanFull(),
                    ])->columns(3),

                // ... Keep Sections 3 & 4 (Government & Emergency) same as before ...
                Forms\Components\Section::make('Government Contributions')
                    ->schema([
                        Forms\Components\TextInput::make('sss_number')->label('SSS Number'),
                        Forms\Components\TextInput::make('philhealth_number')->label('PhilHealth'),
                        Forms\Components\TextInput::make('pagibig_number')->label('PAG-IBIG (HDMF)'),
                        Forms\Components\TextInput::make('tin_number')->label('TIN'),
                    ])->columns(2)->collapsed(),

                Forms\Components\Section::make('In Case of Emergency')
                    ->schema([
                        Forms\Components\TextInput::make('emergency_contact_name')
                            ->label('Contact Person')
                            ->requiredWith('emergency_contact_phone'), // Only required if phone is filled
                        Forms\Components\TextInput::make('emergency_contact_phone')
                            ->label('Contact Number')
                            ->tel()
                            ->numeric(),
                    ])->columns(2)->collapsed(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('employee_code')->sortable()->searchable(),
                Tables\Columns\TextColumn::make('last_name')->sortable()->searchable(),
                Tables\Columns\TextColumn::make('first_name'),
                Tables\Columns\TextColumn::make('department')->sortable(),
                Tables\Columns\TextColumn::make('employment_status')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'regular' => 'success',
                        'probationary' => 'warning',
                        'contractual' => 'gray',
                    }),
            ])
            ->actions([
                // 1. Edit Button (Icon Only)
                Tables\Actions\EditAction::make()
                    ->iconButton(), // <--- This makes it just an icon

                // 2. View QR (Icon Only)
                Tables\Actions\Action::make('qr_code')
                    ->icon('heroicon-o-qr-code')
                    ->label('View QR') // Tooltip when you hover
                    ->iconButton() // <--- Forces icon-only mode
                    ->modalHeading('Employee QR Code')
                    ->modalSubmitAction(false)
                    ->modalCancelAction(false)
                    ->modalContent(fn(Employee $record) => new HtmlString(
                        '<div class="flex justify-center p-4">' .
                            QrCode::size(200)->generate($record->employee_code) .
                            '</div>' .
                            '<div class="text-center mt-2 font-bold">' .
                            $record->employee_code .
                            '</div>'
                    )),

                // 3. Print ID (Icon Only)
                Tables\Actions\Action::make('print_id')
                    ->icon('heroicon-o-identification')
                    ->label('Print ID') // Tooltip when you hover
                    ->iconButton() // <--- Forces icon-only mode
                    ->color('success')
                    ->url(fn(Employee $record) => route('employee.print', $record->id))
                    ->openUrlInNewTab(),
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
            'index' => Pages\ListEmployees::route('/'),
            'create' => Pages\CreateEmployee::route('/create'),
            'edit' => Pages\EditEmployee::route('/{record}/edit'),
        ];
    }
}
