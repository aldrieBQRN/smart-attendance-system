<?php

namespace App\Services;

use App\Models\Employee;
use App\Models\Attendance;
use App\Models\Payroll;
use App\Models\LeaveRequest; // 1. Import the LeaveRequest model
use Carbon\Carbon;

class PayrollService
{
    public function generate(string $startDate, string $endDate)
    {
        $employees = Employee::all();
        $generatedCount = 0;

        foreach ($employees as $employee) {
            // 2. Count actual physical attendance (completed shifts)
            $daysPresent = Attendance::where('employee_id', $employee->id)
                ->whereBetween('date', [$startDate, $endDate])
                ->whereNotNull('time_out')
                ->count();

            // 3. Count approved leave days within this period
            // We assume all approved leaves in this system are "Paid Leaves"
            $paidLeaves = LeaveRequest::where('employee_id', $employee->id)
                ->where('status', 'approved')
                ->where(function ($query) use ($startDate, $endDate) {
                    $query->whereBetween('starts_at', [$startDate, $endDate])
                        ->orWhereBetween('ends_at', [$startDate, $endDate]);
                })
                ->count();

            // 4. Calculate Total Billable Days
            $totalDaysWorked = $daysPresent + $paidLeaves;

            // 5. Calculate Earnings
            $dailyRate = $employee->basic_salary / 22;
            $grossSalary = $totalDaysWorked * $dailyRate;

            // 6. Calculate Deductions
            $tax = ($grossSalary > 10000) ? $grossSalary * 0.10 : 0;
            $sss = ($totalDaysWorked > 0) ? 500 : 0;
            $totalDeductions = $tax + $sss;

            // 7. Final Net Pay (Ensuring no negative values)
            $netSalary = max(0, $grossSalary - $totalDeductions);

            // 8. Save or Update the Record
            if ($totalDaysWorked > 0) {
                Payroll::updateOrCreate(
                    [
                        'employee_id' => $employee->id,
                        'start_date' => $startDate,
                        'end_date' => $endDate,
                    ],
                    [
                        'total_days_worked' => $totalDaysWorked,
                        'gross_salary' => round($grossSalary, 2),
                        'deductions' => round($totalDeductions, 2),
                        'net_salary' => round($netSalary, 2),
                        'status' => 'pending'
                    ]
                );

                $generatedCount++;
            }
        }

        return $generatedCount;
    }
}
