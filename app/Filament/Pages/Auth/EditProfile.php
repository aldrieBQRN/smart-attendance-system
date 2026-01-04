<?php

namespace App\Filament\Pages\Auth;

use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Pages\Auth\EditProfile as BaseEditProfile;

class EditProfile extends BaseEditProfile
{
    public function form(Form $form): Form
    {
        return $form
            ->schema([
                // Section 1: Personal Information
                Section::make('Profile Information')
                    ->description('Update your account\'s profile information and email address.')
                    ->aside()
                    ->schema([
                        TextInput::make('name')
                            ->required()
                            ->maxLength(255),

                        TextInput::make('email')
                            ->label('Email Address')
                            ->email()
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true),
                    ]),

                // Section 2: Security (Password)
                Section::make('Update Password')
                    ->description('Ensure your account is using a long, random password to stay secure.')
                    ->aside()
                    ->schema([
                        TextInput::make('password')
                            ->password()
                            ->revealable()
                            // Only save to the database if the user actually typed something
                            ->dehydrated(fn($state) => filled($state))
                            ->label('New Password'),

                        TextInput::make('passwordConfirmation')
                            ->password()
                            ->revealable()
                            ->same('password')
                            ->dehydrated(false)
                            ->label('Confirm Password'),
                    ]),
            ]);
    }

    protected function getRedirectUrl(): ?string
    {
        // Redirects to the Admin Dashboard (Home)
        return filament()->getHomeUrl();
    }
}
