<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    use HasFactory;

    protected $guarded = ['id']; // Allow saving data

    // This lets us grab the employee's name
    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}
