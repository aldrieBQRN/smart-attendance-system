<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\Layout as PageLayout;
use App\Models\Employee;
use App\Models\Attendance;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

#[PageLayout('components.layouts.app')]
class AttendanceScanner extends Component
{
    public function render()
    {
        return view('livewire.attendance-scanner');
    }

    public function handleScan($code)
    {
        $code = trim($code);

        // ... (Keep your existing Employee finding logic) ...
        $employee = Employee::where('employee_code', $code)->first();

        if (!$employee) {
            // SEND ERROR POPUP
            $this->dispatch('scan-error', message: "Invalid QR Code: {$code}");
            return;
        }

        // ... (Keep your existing Attendance finding logic) ...
        $today = Carbon::today();
        $attendance = Attendance::where('employee_id', $employee->id)
            ->whereDate('date', $today)
            ->first();

        $statusType = "";

        try {
            if (!$attendance) {
                // ... (Keep Time In Logic) ...
                Attendance::create([
                    'employee_id' => $employee->id,
                    'date' => $today,
                    'time_in' => Carbon::now(),
                    'status' => 'present',
                ]);
                $statusType = "Time In";

                // SEND SUCCESS POPUP
                $this->dispatch('scan-success', message: "Welcome, {$employee->first_name}!");
            } elseif ($attendance->time_out == null) {

                // ... (Keep your < 1 minute check) ...
                $minutesDiff = Carbon::parse($attendance->time_in)->diffInMinutes(Carbon::now());
                if ($minutesDiff < 1) {
                    // SEND ERROR POPUP
                    $this->dispatch('scan-error', message: "Wait 1 minute before timing out.");
                    return;
                }

                // ... (Keep Time Out Logic) ...
                $attendance->update(['time_out' => Carbon::now()]);
                $statusType = "Time Out";

                // SEND SUCCESS POPUP
                $this->dispatch('scan-success', message: "Goodbye, {$employee->first_name}!");
            } else {
                // SEND ERROR POPUP
                $this->dispatch('scan-error', message: "Shift completed.");
                return;
            }

            // ... (Keep your Notification Logic exactly as it is) ...
            // (The DB::table insert code we wrote previously)

        } catch (\Exception $e) {
            Log::error("System Error: " . $e->getMessage());
            $this->dispatch('scan-error', message: "System Error. Check logs.");
        }
    }
}
