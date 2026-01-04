<?php

namespace App\Filament\Resources\EmployeeResource\Pages;

use App\Filament\Resources\EmployeeResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Filament\Notifications\Notification;

class EditEmployee extends EditRecord
{
    protected static string $resource = EmployeeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Standard Delete Action
            Actions\DeleteAction::make(),

            // Custom Resend Credentials Action
            Actions\Action::make('resendCredentials')
                ->label('Resend Credentials')
                ->icon('heroicon-o-envelope')
                ->color('info')
                ->requiresConfirmation()
                ->modalHeading('Reset and Resend Password?')
                ->modalDescription('This will generate a new random password and email it to the employee. Their old password will stop working.')
                ->action(function () {
                    $employee = $this->record;

                    if (!$employee->email) {
                        Notification::make()->title('No Email Found')->danger()->send();
                        return;
                    }

                    $newPassword = Str::random(8);

                    // 1. Update the User's password
                    $user = User::where('email', $employee->email)->first();

                    if ($user) {
                        $user->update([
                            'password' => Hash::make($newPassword),
                        ]);

                        try {
                            // 2. Send the professional email
                            Mail::to($user->email)->send(new \App\Mail\EmployeeCredentialsMail(
                                $employee->first_name,
                                $employee->email,
                                $newPassword
                            ));

                            Notification::make()
                                ->title('Credentials Resent')
                                ->body("A new password has been emailed to {$employee->email}.")
                                ->success()
                                ->send();
                        } catch (\Exception $e) {
                            Notification::make()->title('Mail Delivery Failed')->danger()->send();
                        }
                    } else {
                        Notification::make()->title('User Account Missing')->danger()->send();
                    }
                }),
        ];
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
