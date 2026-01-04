<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\AttendanceScanner;
use App\Models\Employee;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Http\Controllers\Employee\PortalController;

// --- 1. GLOBAL & AUTH ROUTES ---

// Show enhanced custom login page
Route::get('/login', function () {
    if (Auth::check()) {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        return $user->hasRole('employee')
            ? redirect()->route('portal.dashboard')
            : redirect('/admin');
    }
    return view('auth.login');
})->name('login');

// Redirect Filament login to custom login
Route::get('/admin/login', function () {
    return redirect()->route('login');
});

Route::get('/', function () {
    return view('welcome');
});

// Authentication Logic
Route::post('/portal/authenticate', function (Request $request) {
    $credentials = $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required'],
    ]);

    if (Auth::attempt($credentials, $request->filled('remember'))) {
        $request->session()->regenerate();

        /** @var \App\Models\User $user */
        $user = Auth::user();

        // Redirect based on role
        if ($user->hasRole('employee')) {
            return redirect()->route('portal.dashboard');
        }

        return redirect()->intended('/admin');
    }

    return back()->withErrors(['email' => 'Invalid credentials.']);
})->name('portal.authenticate');


// --- 2. ADMIN & SECURITY ROUTES ---
Route::middleware(['auth', 'role:Security Guard|super_admin'])->group(function () {
    Route::get('/scan', AttendanceScanner::class);
});

// Print ID Card Route
Route::get('/employee/{id}/print', function ($id) {
    $employee = Employee::findOrFail($id);
    return view('pdf.id-card', compact('employee'));
})->name('employee.print');


// --- 3. EMPLOYEE PORTAL ROUTES ---
Route::middleware(['auth'])->group(function () {

    // Main Dashboard
    Route::get('/portal/dashboard', [PortalController::class, 'index'])->name('portal.dashboard');

    // Secure Logout - Prevents 419 errors
    Route::post('/portal/logout', function (Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    })->name('portal.logout');

    // Handle Password Update
    Route::post('/portal/password-update', function (Request $request) {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'min:8', 'confirmed'],
        ]);

        /** @var \App\Models\User $user */
        $user = Auth::user();
        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return back()->with('success', 'Password updated successfully!');
    })->name('portal.password.update');

    // Handle Leave Request Submission
    Route::post('/portal/leave', function (Request $request) {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $employee = Employee::where('user_id', $user->id)->firstOrFail();

        \App\Models\LeaveRequest::create([
            'employee_id' => $employee->id,
            'type'        => $request->leave_type,
            'starts_at'   => $request->start_date,
            'ends_at'     => $request->end_date,
            'reason'      => $request->reason,
            'status'      => 'pending',
        ]);

        return back()->with('success', 'Leave request submitted successfully!');
    })->name('portal.leave.store');
});
