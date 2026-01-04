<?php

namespace App\Filament\Resources\EmployeeResource\Pages;

use App\Filament\Resources\EmployeeResource;
use Filament\Resources\Pages\CreateRecord;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;
use Filament\Notifications\Notification;

class CreateEmployee extends CreateRecord
{
    protected static string $resource = EmployeeResource::class;

    protected function afterCreate(): void
    {
        $employee = $this->record;

        if (!$employee->email) return;

        $tempPassword = Str::random(8);

        // This prevents the "UniqueConstraintViolationException"
        $user = User::updateOrCreate(
            ['email' => $employee->email],
            [
                'name' => $employee->first_name . ' ' . $employee->last_name,
                'password' => Hash::make($tempPassword),
            ]
        );

        $role = Role::firstOrCreate(['name' => 'employee', 'guard_name' => 'web']);
        $user->assignRole($role);

        $employee->update(['user_id' => $user->id]);

        try {
            // Send email only once
            Mail::to($user->email)->send(new \App\Mail\EmployeeCredentialsMail(
                $employee->first_name,
                $employee->email,
                $tempPassword
            ));

            Notification::make()
                ->title('Credentials Sent')
                ->body("Account created and login details emailed to {$employee->email}.")
                ->success()
                ->send();
        } catch (\Exception $e) {
            Notification::make()->title('Email Failed')->danger()->send();
        }
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
