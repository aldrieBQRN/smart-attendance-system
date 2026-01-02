<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ID Card - {{ $employee->first_name }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Inter', sans-serif; -webkit-print-color-adjust: exact; print-color-adjust: exact; }

        .card-container {
            width: 85.6mm;
            height: 53.98mm;
            position: relative;
            overflow: hidden;
            border-radius: 3mm;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            border: 1px solid #e5e7eb;
            flex-shrink: 0;
        }

        .smart-chip {
            background: linear-gradient(135deg, #d4af37 0%, #f9e58a 50%, #d4af37 100%);
            border: 1px solid #b5921f;
            border-radius: 4px;
        }

        @media print {
            body {
                background: white;
                margin: 0;
                padding: 0;
                height: 100vh;
                display: flex;
                align-items: center;
                justify-content: center;
            }
            .no-print { display: none !important; }
            .card-wrapper {
                gap: 5mm;
                flex-direction: row;
                box-shadow: none;
            }
            .card-container {
                box-shadow: none;
                border: 1px dashed #ccc;
            }
        }
    </style>
</head>
<body class="bg-slate-100 min-h-screen flex flex-col items-center justify-center p-4">

    <div class="card-wrapper flex flex-col md:flex-row gap-8 items-center justify-center">

        <div class="card-container flex flex-col bg-slate-900">

            <div class="h-12 flex items-center justify-between px-4 relative overflow-hidden shrink-0">
                <div class="absolute -bottom-4 -right-4 w-20 h-20 bg-blue-600 rounded-full opacity-50 blur-xl"></div>
                <div class="z-10">
                    <h1 class="text-white font-bold tracking-wider text-xs uppercase">HRMS Corp</h1>
                    <p class="text-[0.5rem] text-blue-200">OFFICIAL EMPLOYEE BADGE</p>
                </div>
                <div class="w-7 h-7 rounded bg-white/10 flex items-center justify-center border border-white/20 z-10">
                    <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                </div>
            </div>

            <div class="flex-1 flex p-3 gap-3 items-center relative bg-white">

                <div class="flex flex-col gap-2 w-20 flex-shrink-0 items-center">

                    <div class="w-20 h-20 rounded-lg bg-gray-200 overflow-hidden border-2 border-white shadow-sm">
                        @if($employee->profile_photo_path)
                            <img src="{{ asset('storage/' . $employee->profile_photo_path) }}"
                                 class="w-full h-full object-cover object-top"
                                 alt="Photo">
                        @else
                            <img src="https://ui-avatars.com/api/?name={{ $employee->first_name }}+{{ $employee->last_name }}&background=0f172a&color=fff&size=128"
                                 class="w-full h-full object-cover">
                        @endif
                    </div>

                    <div class="smart-chip w-8 h-6 shadow-sm"></div>
                </div>

                <div class="flex-1 flex flex-col justify-center gap-0.5 z-10">
                    <div class="border-b border-gray-100 pb-1 mb-1">
                        <h2 class="text-sm font-bold text-slate-900 leading-tight uppercase truncate">
                            {{ $employee->first_name }}
                        </h2>
                        <h2 class="text-sm font-bold text-slate-900 leading-none uppercase truncate">
                            {{ $employee->last_name }}
                        </h2>
                    </div>

                    <span class="bg-blue-50 text-blue-700 text-[0.5rem] font-bold px-1.5 py-0.5 rounded uppercase tracking-wide border border-blue-100 self-start">
                        {{ $employee->position ?? 'STAFF' }}
                    </span>

                    <div class="grid grid-cols-2 gap-x-1 gap-y-1 mt-1 text-[0.5rem]">
                        <div>
                            <span class="text-gray-400 block uppercase text-[0.4rem]">ID No.</span>
                            <span class="font-mono font-bold text-slate-700">{{ $employee->employee_code }}</span>
                        </div>
                        <div>
                            <span class="text-gray-400 block uppercase text-[0.4rem]">Dept.</span>
                            <span class="font-semibold text-slate-700 truncate">{{ $employee->department ?? 'General' }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="h-1.5 w-full bg-gradient-to-r from-blue-600 via-blue-400 to-slate-900 shrink-0"></div>
        </div>

        <div class="card-container flex flex-col bg-white">
            <div class="h-8 bg-slate-800 w-full mt-2 shrink-0"></div>

            <div class="flex-1 flex flex-col items-center justify-center p-3">
                <div class="flex gap-3 items-center w-full">
                    <div class="p-1 bg-white border border-slate-100 rounded shadow-sm">
                        {!! QrCode::size(65)->margin(0)->generate($employee->employee_code) !!}
                    </div>
                    <div class="flex-1 text-[0.4rem] text-gray-500 leading-tight text-justify">
                        <p class="mb-1">Property of <strong>HRMS Corp</strong>.</p>
                        <p>Return to: 123 Tech Ave, Silicon Valley.</p>
                        <p class="font-bold text-slate-700 mt-1">support@hrms.com</p>
                    </div>
                </div>

                <div class="w-full mt-2 flex items-end gap-2">
                    <div class="flex-1 border-b border-gray-300 h-6"></div>
                    <span class="text-[0.4rem] text-gray-400 uppercase">Sign</span>
                </div>
            </div>

            <div class="py-1 bg-slate-50 w-full text-center border-t border-gray-100 shrink-0">
                <p class="text-[0.4rem] text-gray-400 tracking-widest font-mono">SECURE ACCESS TOKEN</p>
            </div>
        </div>

    </div>

    <div class="fixed bottom-8 flex gap-4 no-print">
        <button onclick="window.print()" class="flex items-center gap-2 px-6 py-3 bg-slate-900 text-white rounded-full hover:bg-slate-800 shadow-xl transition-all font-medium">
            Print Badges
        </button>
        <button onclick="window.close()" class="px-6 py-3 bg-white text-slate-700 border border-slate-200 rounded-full hover:bg-slate-50 shadow-md transition-all font-medium">
            Close
        </button>
    </div>

</body>
</html>