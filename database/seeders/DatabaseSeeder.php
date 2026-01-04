<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Employee;
use App\Models\Attendance;
use App\Models\LeaveRequest;
use App\Models\Payroll;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Faker\Factory as Faker;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create();

        // 1. Setup Roles (Admin & HR)
        $this->setupRoles();

        // 2. Create 30 Employees
        $departments = ['IT', 'HR', 'Sales', 'Marketing', 'Finance', 'Operations'];

        for ($i = 0; $i < 30; $i++) {
            $emp = Employee::create([
                'employee_code' => 'EMP-' . strtoupper(Str::random(6)),
                'first_name' => $faker->firstName,
                'last_name' => $faker->lastName,
                'department' => $faker->randomElement($departments),
                'position' => 'Staff',
                'date_hired' => $faker->dateTimeBetween('-1 year', '-1 month'),
                'employment_status' => 'regular',
                'basic_salary' => $faker->numberBetween(20000, 50000),
            ]);

            // --- ATTENDANCE: FULL HALF MONTH (Jan 1 - Jan 15) ---
            $startOfMonth = Carbon::now()->startOfMonth();
            $halfMonth = Carbon::now()->startOfMonth()->addDays(14); // Up to Jan 15

            for ($date = $startOfMonth->copy(); $date->lte($halfMonth); $date->addDay()) {
                if ($date->isWeekend()) continue;

                // 95% attendance rate so charts look full
                if ($faker->boolean(95)) {
                    // 85% On Time, 15% Late
                    $status = $faker->boolean(85) ? 'Present' : 'Late';

                    // Time Logic:
                    // Present = 7:00 - 7:59 AM
                    // Late = 8:01 - 9:30 AM
                    $timeIn = $status === 'Present'
                        ? $date->copy()->setTime(7, $faker->numberBetween(30, 59))
                        : $date->copy()->setTime(8, $faker->numberBetween(1, 30));

                    Attendance::create([
                        'employee_id' => $emp->id,
                        'date' => $date->toDateString(),
                        'time_in' => $timeIn->toTimeString(),
                        'time_out' => $timeIn->copy()->addHours(9)->toTimeString(),
                        'status' => $status,
                    ]);
                } else {
                    // Occasionally mark as Absent for the chart data
                    // (Optional: if you track 'Absent' in DB, create record here)
                }
            }

            // --- PAYROLL (Jan 1 - Jan 15) ---
            Payroll::create([
                'employee_id' => $emp->id,
                'start_date' => Carbon::now()->startOfMonth(),
                'end_date' => Carbon::now()->startOfMonth()->addDays(14),
                'total_days_worked' => 11,
                'gross_salary' => round($emp->basic_salary / 2, 2),
                'deductions' => 800,
                'net_salary' => round(($emp->basic_salary / 2) - 800, 2),
                'status' => 'paid',
            ]);

            // --- LEAVES ---
            if ($faker->boolean(40)) {
                LeaveRequest::create([
                    'employee_id' => $emp->id,
                    'type' => $faker->randomElement(['vacation', 'sick']),
                    'starts_at' => Carbon::now()->addDays(rand(16, 20)), // Future leave
                    'ends_at' => Carbon::now()->addDays(rand(21, 23)),
                    'reason' => 'Mid-month break',
                    'status' => 'pending',
                ]);
            }
        }
    }

    private function setupRoles()
    {
        // Admin
        $user = User::firstOrCreate(['email' => 'admin@admin.com'], ['name' => 'Admin', 'password' => Hash::make('password')]);
        $role = Role::firstOrCreate(['name' => 'super_admin', 'guard_name' => 'web']);
        $user->assignRole($role);

        // HR
        $hr = User::firstOrCreate(['email' => 'hr@admin.com'], ['name' => 'HR', 'password' => Hash::make('password')]);
        $hrRole = Role::firstOrCreate(['name' => 'hr_manager', 'guard_name' => 'web']);

        $perms = Permission::where('name', 'LIKE', '%_employee')
            ->orWhere('name', 'LIKE', '%_attendance')
            ->orWhere('name', 'LIKE', '%_payroll')
            ->orWhere('name', 'LIKE', '%_leave_request')
            ->orWhere('name', 'LIKE', '%_widget')
            ->get();
        $hrRole->syncPermissions($perms);
        $hr->assignRole($hrRole);
    }
}
