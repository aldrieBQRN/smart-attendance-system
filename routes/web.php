<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\AttendanceScanner;
use App\Models\Employee;
use Illuminate\Support\Facades\Auth; // Import Auth
use Illuminate\Http\Request;         // Import Request

// --- 1. GLOBAL REDIRECTS ---
// Fix "Route [login] not defined" by sending guests to Admin Login
Route::get('/login', function () {
    return redirect('/admin/login');
})->name('login');

Route::get('/', function () {
    return view('welcome');
});

// --- 2. ADMIN & SECURITY ROUTES ---
// Protect the scanner: Only Security Guards or Super Admins can see it
Route::middleware(['auth', 'role:Security Guard|super_admin'])->group(function () {
    Route::get('/scan', AttendanceScanner::class);
});

// Print ID Card Route (Admin Feature)
Route::get('/admin/employee/{id}/print', function ($id) {
    $employee = Employee::findOrFail($id);
    return view('pdf.id-card', compact('employee'));
})->name('employee.print');


// --- 3. EMPLOYEE PORTAL ROUTES (New) ---

// A. Employee Login Page
Route::get('/portal/login', function () {
    // If already logged in, go straight to dashboard
    if (Auth::check()) {
        return redirect()->route('portal.dashboard');
    }
    return view('portal.login');
})->name('portal.login');

// B. Handle Login Logic (POST request)
Route::post('/portal/authenticate', function (Request $request) {
    $credentials = $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required'],
    ]);

    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();
        return redirect()->intended('/portal/dashboard');
    }

    return back()->withErrors([
        'email' => 'The provided credentials do not match our records.',
    ]);
})->name('portal.authenticate');

// C. Protected Portal Routes (Dashboard & Logout)
Route::middleware(['auth'])->group(function () {

    Route::get('/portal/dashboard', function () {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // We use .with('leaveRequests') to grab the data from the other table
        $employee = Employee::where('user_id', $user->id)
            ->with('leaveRequests')
            ->first();

        if (!$employee) {
            Auth::logout();
            return redirect('/portal/login');
        }

        return view('portal.dashboard', compact('employee'));
    })->name('portal.dashboard');

    // Logout Action
    Route::post('/portal/logout', function (Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/portal/login');
    })->name('portal.logout');

    // Handle Leave Request Submission
    Route::post('/portal/leave', function (\Illuminate\Http\Request $request) {
        $user = Auth::user();
        $employee = Employee::where('user_id', $user->id)->first();

        \App\Models\LeaveRequest::create([
            'employee_id' => $employee->id,
            'type'        => $request->leave_type,
            'starts_at'   => $request->start_date, // Change start_date to starts_at
            'ends_at'     => $request->end_date,   // Change end_date to ends_at
            'reason'      => $request->reason,
            'status'      => 'pending',
        ]);

        return back()->with('success', 'Leave request submitted successfully!');
    })->name('portal.leave.store');
});
