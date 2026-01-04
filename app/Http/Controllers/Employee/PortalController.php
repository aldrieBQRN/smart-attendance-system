<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller; // This now points to the file we just created
use App\Models\Employee;
use Illuminate\Support\Facades\Auth;

class PortalController extends Controller
{
    public function index()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // Fetch employee data and their leave requests
        $employee = \App\Models\Employee::where('user_id', $user->id)
            ->with('leaveRequests')
            ->first();

        if (!$employee) {
            abort(404, 'Employee record not found.');
        }

        // This looks for resources/views/portal/dashboard.blade.php
        return view('portal.dashboard', compact('employee'));
    }
}
