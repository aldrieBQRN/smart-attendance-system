<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    use HasFactory;

    protected $fillable = [
        // --- LINK TO USER ACCOUNT (New for Portal) ---
        'user_id',

        // Basic Info
        'employee_code',
        'first_name',
        'last_name',
        'email',
        'department',
        'position',
        'date_hired',
        'employment_status',
        'basic_salary',
        'profile_photo_path',

        // --- CONTACT & PERSONAL ---
        'phone_number',
        'address',
        'date_of_birth',
        'gender',
        'civil_status',

        // --- GOVERNMENT IDS ---
        'sss_number',
        'philhealth_number',
        'pagibig_number',
        'tin_number',

        // --- EMERGENCY CONTACT ---
        'emergency_contact_name',
        'emergency_contact_phone',
    ];

    // app/Models/Employee.php

    public function leaveRequests()
    {
        // Ensure this matches your model name
        return $this->hasMany(LeaveRequest::class);
    }

    /**
     * Relationship: An Employee belongs to a User Account.
     * This allows them to login to the Self-Service Portal.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
