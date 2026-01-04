<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Employee Portal</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="bg-slate-50 text-slate-900 min-h-screen">

    <nav class="bg-white border-b border-slate-200 px-6 py-4 flex justify-between items-center sticky top-0 z-50">
        <div class="flex items-center gap-3">
            <div class="w-8 h-8 bg-blue-600 rounded-lg flex items-center justify-center text-white font-bold">H</div>
            <span class="font-bold text-lg tracking-tight text-slate-800">HRMS Portal</span>
        </div>
        <div class="flex items-center gap-4">
            <span class="text-sm text-slate-500 hidden md:inline">{{ Auth::user()->email }}</span>
            <form action="{{ route('portal.logout') }}" method="POST">
                @csrf
                <button class="text-sm font-medium text-red-600 hover:text-red-700">Sign Out</button>
            </form>
        </div>
    </nav>

    <main class="max-w-5xl mx-auto p-6 lg:p-10">

        @if(session('success'))
            <div class="mb-6 p-4 bg-green-50 border border-green-200 text-green-700 rounded-xl flex items-center gap-3 animate-bounce">
                <span>✅</span> {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-700 rounded-xl">
                <ul class="list-disc ml-5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <header class="mb-10">
            <h1 class="text-3xl font-extrabold text-slate-900">Welcome, {{ $employee->first_name }} 👋</h1>
            <p class="text-slate-500 mt-2">Here is your employment overview.</p>
        </header>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="md:col-span-1">
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 flex flex-col items-center">
                    <h2 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-4 text-center">Your Digital ID</h2>

                    <div class="relative w-full aspect-[1.586/1] bg-slate-900 rounded-xl overflow-hidden shadow-2xl text-white p-4 flex flex-col justify-between mb-4 transform hover:scale-105 transition-transform duration-300">
                        <div class="absolute top-0 right-0 w-32 h-32 bg-blue-500 rounded-full blur-3xl opacity-20 -mr-10 -mt-10"></div>
                        <div class="flex justify-between items-start z-10">
                            <div>
                                <p class="text-[10px] opacity-60 uppercase tracking-widest">HRMS Corp</p>
                                <p class="font-bold text-sm">{{ $employee->position }}</p>
                            </div>
                            <img src="https://api.qrserver.com/v1/create-qr-code/?size=100x100&data={{ $employee->employee_code }}&color=ffffff&bgcolor=0f172a" class="w-10 h-10 rounded-sm border border-white/20">
                        </div>
                        <div class="z-10 flex items-end gap-3">
                            <img src="https://ui-avatars.com/api/?name={{ urlencode($employee->first_name . ' ' . $employee->last_name) }}&background=2563eb&color=fff" class="w-12 h-12 rounded-lg border-2 border-white/20">
                            <div>
                                <p class="text-lg font-bold leading-none">{{ $employee->first_name }}</p>
                                <p class="text-lg font-bold leading-none text-blue-200">{{ $employee->last_name }}</p>
                                <p class="text-[10px] font-mono opacity-60 mt-1">{{ $employee->employee_code }}</p>
                            </div>
                        </div>
                    </div>

                    <a href="{{ route('employee.print', $employee->id) }}" target="_blank" class="w-full py-2 bg-slate-900 text-white text-center rounded-lg text-sm font-medium hover:bg-slate-800 transition flex items-center justify-center gap-2">
                        📥 Download Full ID
                    </a>
                </div>
            </div>

            <div class="md:col-span-2 flex flex-col gap-6">
                <div class="grid grid-cols-2 gap-4">
                    <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
                        <p class="text-xs text-slate-500 uppercase font-bold">Status</p>
                        <p class="text-xl font-bold text-green-600 mt-1 capitalize flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-green-500 animate-pulse"></span>
                            {{ $employee->employment_status }}
                        </p>
                    </div>
                    <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
                        <p class="text-xs text-slate-500 uppercase font-bold">Department</p>
                        <p class="text-xl font-bold text-slate-800 mt-1 capitalize">{{ $employee->department }}</p>
                    </div>
                </div>

                <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
                    <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50 flex justify-between items-center">
                        <h3 class="font-bold text-slate-800">Personal Details</h3>
                        <button onclick="toggleModal('passwordModal')" class="text-xs font-bold text-blue-600 hover:text-blue-800 uppercase">
                            Change Password
                        </button>
                    </div>
                    <div class="p-6 grid grid-cols-1 sm:grid-cols-2 gap-y-4 text-sm">
                        <div>
                            <p class="text-slate-400 text-xs uppercase font-bold">Email Address</p>
                            <p class="font-medium text-slate-700">{{ $employee->email }}</p>
                        </div>
                        <div>
                            <p class="text-slate-400 text-xs uppercase font-bold">Phone Number</p>
                            <p class="font-medium text-slate-700">{{ $employee->phone_number ?? 'N/A' }}</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
                    <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50 flex justify-between items-center">
                        <h3 class="font-bold text-slate-800">My Leave Requests</h3>
                        <button onclick="toggleModal('leaveModal')" class="text-xs bg-blue-600 text-white px-3 py-1.5 rounded-md hover:bg-blue-700 font-bold shadow-md">
                            + New Request
                        </button>
                    </div>
                    <div class="p-0 overflow-x-auto">
                        <table class="w-full text-sm text-left">
                            <thead class="bg-slate-50 text-slate-500 uppercase text-[10px] font-bold">
                                <tr>
                                    <th class="px-6 py-3">Type</th>
                                    <th class="px-6 py-3">Dates</th>
                                    <th class="px-6 py-3">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @forelse($employee->leaveRequests ?? [] as $leave)
                                    <tr class="hover:bg-slate-50">
                                        <td class="px-6 py-4 font-medium capitalize">{{ $leave->type }}</td>
                                        <td class="px-6 py-4 text-slate-500">{{ $leave->starts_at }} - {{ $leave->ends_at }}</td>
                                        <td class="px-6 py-4">
                                            <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase border">
                                                {{ $leave->status }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="3" class="px-6 py-10 text-center text-slate-400 italic">No leave requests found.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <div id="leaveModal" class="fixed inset-0 bg-slate-900/60 hidden backdrop-blur-sm z-[100] flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full p-8 text-left">
            <h2 class="text-xl font-bold text-slate-900 mb-6">📅 Apply for Leave</h2>
            <form action="{{ route('portal.leave.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Leave Type</label>
                    <select name="leave_type" required class="w-full border border-slate-200 rounded-lg px-3 py-2 text-sm">
                        <option value="sick">Sick Leave</option>
                        <option value="vacation">Vacation Leave</option>
                    </select>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Start Date</label>
                        <input type="date" name="start_date" required class="w-full border border-slate-200 rounded-lg px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-1">End Date</label>
                        <input type="date" name="end_date" required class="w-full border border-slate-200 rounded-lg px-3 py-2 text-sm">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Reason</label>
                    <textarea name="reason" rows="3" required class="w-full border border-slate-200 rounded-lg px-3 py-2 text-sm"></textarea>
                </div>
                <div class="flex gap-3 pt-4">
                    <button type="button" onclick="toggleModal('leaveModal')" class="flex-1 py-2 font-medium">Cancel</button>
                    <button type="submit" class="flex-1 py-2 bg-blue-600 text-white font-bold rounded-lg shadow-lg">Submit</button>
                </div>
            </form>
        </div>
    </div>

    <div id="passwordModal" class="fixed inset-0 bg-slate-900/60 hidden backdrop-blur-sm z-[100] flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full p-8 text-left">
            <h2 class="text-xl font-bold text-slate-900 mb-6 font-mono tracking-tighter">🔒 Change Password</h2>
            <form action="{{ route('portal.password.update') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Current Password</label>
                    <input type="password" name="current_password" required class="w-full border border-slate-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                </div>
                <hr class="border-slate-100">
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase mb-1">New Password</label>
                    <input type="password" name="password" required class="w-full border border-slate-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Confirm Password</label>
                    <input type="password" name="password_confirmation" required class="w-full border border-slate-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                </div>
                <div class="flex gap-3 pt-6">
                    <button type="button" onclick="toggleModal('passwordModal')" class="flex-1 py-2 text-slate-500 font-medium rounded-lg">Cancel</button>
                    <button type="submit" class="flex-1 py-2 bg-slate-900 text-white font-bold rounded-lg hover:bg-slate-800 shadow-xl">Update Password</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function toggleModal(id) {
            document.getElementById(id).classList.toggle('hidden');
        }
    </script>
</body>
</html>