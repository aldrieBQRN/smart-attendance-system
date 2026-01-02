<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payroll extends Model
{
    use HasFactory;

    /**
     * The attributes that aren't mass-assignable.
     */
    protected $guarded = ['id'];

    /**
     * The attributes that should be cast.
     * * This is critical! It converts the database strings into Carbon date objects
     * so you can use ->format('M d, Y') in your PDF and Filament table.
     */
    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'gross_salary' => 'decimal:2',
        'deductions' => 'decimal:2',
        'net_salary' => 'decimal:2',
    ];

    /**
     * Get the employee that owns the payroll record.
     */
    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }
}
