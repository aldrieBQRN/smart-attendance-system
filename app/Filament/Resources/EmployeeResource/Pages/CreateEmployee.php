<?php

namespace App\Filament\Resources\EmployeeResource\Pages;

use App\Filament\Resources\EmployeeResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Mail;
use App\Mail\WelcomeEmployeeMail;
use Filament\Notifications\Notification;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash; // <--- ADD THIS LINE

class CreateEmployee extends CreateRecord
{
    protected static string $resource = EmployeeResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function afterCreate(): void
    {
        $employee = $this->record;

        if ($employee->email) {
            $tempPassword = Str::random(8);

            // Use updateOrCreate to ensure the password is SET to the temp one
            $user = \App\Models\User::updateOrCreate(
                ['email' => $employee->email],
                [
                    'name' => $employee->first_name . ' ' . $employee->last_name,
                    'password' => Hash::make($tempPassword),
                ]
            );

            $employee->update(['user_id' => $user->id]);

            Mail::to($employee->email)->send(new WelcomeEmployeeMail($employee, $tempPassword));

            Notification::make()
                ->title('Welcome Email Sent')
                ->body("Login credentials sent to {$employee->email}")
                ->success()
                ->send();
        }
    }
}
