<?php

namespace App\Services;

use App\Models\Employee;
use App\Models\Attendance;
use App\Models\Payroll;
use App\Models\LeaveRequest;
use Carbon\Carbon;

class PayrollService
{
    public function generate(string $startDate, string $endDate)
    {
        $employees = Employee::all();
        $generatedCount = 0;

        foreach ($employees as $employee) {
            // 1. Count actual physical attendance
            $daysPresent = Attendance::where('employee_id', $employee->id)
                ->whereBetween('date', [$startDate, $endDate])
                ->whereNotNull('time_out') // Only count completed shifts
                ->count();

            // 2. Count approved leave DAYS (Fixing the count bug)
            $leaveRecords = LeaveRequest::where('employee_id', $employee->id)
                ->where('status', 'approved')
                ->where(function ($query) use ($startDate, $endDate) {
                    $query->whereBetween('starts_at', [$startDate, $endDate])
                        ->orWhereBetween('ends_at', [$startDate, $endDate]);
                })
                ->get(); // Get records instead of just counting rows

            $paidLeaveDays = 0;
            foreach ($leaveRecords as $leave) {
                // Calculate duration of each leave request
                $start = Carbon::parse($leave->starts_at);
                $end = Carbon::parse($leave->ends_at);

                // Add +1 because Jan 1 to Jan 1 is 1 day, not 0
                $paidLeaveDays += $start->diffInDays($end) + 1;
            }

            // 3. Calculate Total Billable Days
            $totalDaysWorked = $daysPresent + $paidLeaveDays;

            // 4. Calculate Earnings (Using daily_rate as primary)
            // If you don't have basic_salary in DB, this prevents errors
            $dailyRate = $employee->daily_rate ?? ($employee->basic_salary / 22 ?? 500);
            $grossSalary = $totalDaysWorked * $dailyRate;

            // 5. Calculate Deductions
            $tax = ($grossSalary > 10000) ? $grossSalary * 0.10 : 0;
            $sss = ($totalDaysWorked > 0) ? 500 : 0;
            $totalDeductions = $tax + $sss;

            // 6. Final Net Pay
            $netSalary = max(0, $grossSalary - $totalDeductions);

            // 7. Save or Update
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
