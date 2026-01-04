<?php

namespace App\Http\Responses;

use Filament\Http\Responses\Auth\Contracts\LoginResponse as LoginResponseContract;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Livewire\Features\SupportRedirects\Redirector;

class LoginResponse implements LoginResponseContract
{
    public function toResponse($request): RedirectResponse|Redirector
    {
        // FIX: This comment tells VS Code that $user is YOUR User model
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // 1. If user is an Employee, send them to the Employee Panel
        if ($user->hasRole('employee')) {
            return redirect()->route('portal.dashboard');
        }

        // 2. If user is HR or Super Admin, send them to the Admin Panel
        if ($user->hasRole(['super_admin', 'hr_manager'])) {
            return redirect()->to('/admin');
        }

        // Default fallback (e.g., if no role found)
        return redirect()->to('/admin');
    }
}
