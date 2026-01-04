<?php

namespace App\Models;

use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable implements FilamentUser
{
    use HasApiTokens, HasFactory, Notifiable;
    use HasRoles; // Required for $user->hasRole() to work

    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        // IMPORTANT: We removed 'password' => 'hashed' to prevent "Double Hashing"
        // which was causing your "Credentials do not match" error.
    ];

    /**
     * This method controls who can "Enter" the door of each panel.
     */
    public function canAccessPanel(Panel $panel): bool
    {
        // 1. Admin Panel Gate (The main login door)
        if ($panel->getId() === 'admin') {
            // We MUST allow 'employee' here.
            // If we return false for employees, they get kicked out before redirecting.
            return $this->hasRole(['super_admin', 'hr_manager', 'employee']);
        }

        // 2. Employee Panel Gate
        if ($panel->getId() === 'employee') {
            // Only employees (and admins for testing) can enter this specific area.
            return $this->hasRole(['employee', 'super_admin', 'hr_manager']);
        }

        return false;
    }
}
