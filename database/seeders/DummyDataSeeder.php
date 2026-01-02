<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Employee;
use App\Models\Attendance;
use App\Models\LeaveRequest;
use Carbon\Carbon;

class DummyDataSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Create 5 Employees
        $employees = [
            ['first_name' => 'Alice', 'last_name' => 'Smith', 'code' => 'EMP-001', 'salary' => 30000],
            ['first_name' => 'Bob', 'last_name' => 'Jones', 'code' => 'EMP-002', 'salary' => 25000],
            ['first_name' => 'Charlie', 'last_name' => 'Brown', 'code' => 'EMP-003', 'salary' => 45000],
        ];

        foreach ($employees as $data) {
            $emp = Employee::create([
                'employee_code' => $data['code'],
                'first_name' => $data['first_name'],
                'last_name' => $data['last_name'],
                'date_hired' => now()->subYear(),
                'basic_salary' => $data['salary'],
                'employment_status' => 'regular',
            ]);

            // 2. Create 10 days of attendance for each
            for ($i = 1; $i <= 10; $i++) {
                Attendance::create([
                    'employee_id' => $emp->id,
                    'date' => Carbon::parse("2026-01-$i"),
                    'time_in' => '08:00:00',
                    'time_out' => '17:00:00',
                ]);
            }

            // 3. Create 1 Approved Leave for each
            LeaveRequest::create([
                'employee_id' => $emp->id,
                'type' => 'vacation',
                'starts_at' => '2026-01-11',
                'ends_at' => '2026-01-11',
                'status' => 'approved',
                'reason' => 'Family trip',
            ]);
        }
    }
}
