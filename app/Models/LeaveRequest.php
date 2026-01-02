<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LeaveRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'type',
        'starts_at', // Match image_c2a940.jpg
        'ends_at',   // Match image_c2a940.jpg
        'reason',
        'status',
    ];

    /**
     * Relationship: A leave request belongs to an employee.
     */
    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}
