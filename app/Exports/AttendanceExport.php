<?php

namespace App\Exports;

use App\Models\Attendance;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class AttendanceExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        // Fetch all attendance records with employee details
        return Attendance::with('employee')->get();
    }

    public function headings(): array
    {
        return ['Employee Name', 'Date', 'Time In', 'Time Out', 'Status'];
    }

    public function map($attendance): array
    {
        return [
            $attendance->employee->first_name . ' ' . $attendance->employee->last_name,
            $attendance->date,
            $attendance->time_in,
            $attendance->time_out,
            $attendance->status,
        ];
    }
}
