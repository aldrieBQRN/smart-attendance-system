<x-filament-widgets::widget>
    <x-filament::section>
        {{-- Widget Header --}}
        <div class="flex items-center gap-x-3 mb-4">
            <div class="p-1.5 bg-gray-100 rounded-lg dark:bg-white/10">
                {{-- Header Icon: Dark Gray in Light Mode, White in Dark Mode --}}
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5 text-gray-600 dark:text-gray-300">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z" />
                </svg>
            </div>
            <div>
                <h2 class="text-base font-bold tracking-tight text-gray-950 dark:text-white">
                    Quick Actions
                </h2>
            </div>
        </div>

        {{-- Action List --}}
        <div class="grid grid-cols-1 gap-3">

            {{-- 1. Add Employee (Blue Icon) --}}
            <a href="{{ \App\Filament\Resources\EmployeeResource::getUrl('create') }}"
               class="flex items-center p-3 space-x-4 transition-all bg-white border border-gray-200 rounded-xl hover:bg-gray-50 dark:bg-gray-900 dark:border-white/10 dark:hover:bg-white/5 group">

                {{-- Icon Box: Light Blue Background, Dark Blue Icon --}}
                <div class="flex items-center justify-center w-10 h-10 bg-blue-50 rounded-lg group-hover:scale-105 transition-transform dark:bg-blue-400/10">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5 text-blue-600 dark:text-blue-400">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zM4 19.235v-.11a6.375 6.375 0 0112.75 0v.109A12.318 12.318 0 0110.374 21c-2.331 0-4.512-.645-6.374-1.766z" />
                    </svg>
                </div>

                <div class="flex-1">
                    <h3 class="text-sm font-bold text-gray-950 dark:text-white group-hover:text-blue-600 transition-colors">
                        New Employee
                    </h3>
                    <p class="text-xs text-gray-500 dark:text-gray-400">Register staff</p>
                </div>

                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4 text-gray-400 group-hover:text-blue-600">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                </svg>
            </a>

            {{-- 2. New Leave Request (Amber Icon) --}}
            <a href="{{ \App\Filament\Resources\LeaveRequestResource::getUrl('create') }}"
               class="flex items-center p-3 space-x-4 transition-all bg-white border border-gray-200 rounded-xl hover:bg-gray-50 dark:bg-gray-900 dark:border-white/10 dark:hover:bg-white/5 group">

                <div class="flex items-center justify-center w-10 h-10 bg-amber-50 rounded-lg group-hover:scale-105 transition-transform dark:bg-amber-400/10">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5 text-amber-600 dark:text-amber-400">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />
                    </svg>
                </div>

                <div class="flex-1">
                    <h3 class="text-sm font-bold text-gray-950 dark:text-white group-hover:text-amber-600 transition-colors">
                        File Leave
                    </h3>
                    <p class="text-xs text-gray-500 dark:text-gray-400">Apply for time off</p>
                </div>

                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4 text-gray-400 group-hover:text-amber-600">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                </svg>
            </a>

            {{-- 3. Run Payroll (Green Icon) --}}
            <a href="{{ \App\Filament\Resources\PayrollResource::getUrl('index') }}"
               class="flex items-center p-3 space-x-4 transition-all bg-white border border-gray-200 rounded-xl hover:bg-gray-50 dark:bg-gray-900 dark:border-white/10 dark:hover:bg-white/5 group">

                <div class="flex items-center justify-center w-10 h-10 bg-emerald-50 rounded-lg group-hover:scale-105 transition-transform dark:bg-emerald-400/10">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5 text-emerald-600 dark:text-emerald-400">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0zm3 0h.008v.008H18V10.5zm-12 0h.008v.008H6V10.5z" />
                    </svg>
                </div>

                <div class="flex-1">
                    <h3 class="text-sm font-bold text-gray-950 dark:text-white group-hover:text-emerald-600 transition-colors">
                        Run Payroll
                    </h3>
                    <p class="text-xs text-gray-500 dark:text-gray-400">Process salaries</p>
                </div>

                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4 text-gray-400 group-hover:text-emerald-600">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                </svg>
            </a>

            {{-- 4. QR Scanner (Purple Icon) --}}
            <a href="/scan" target="_blank"
               class="flex items-center p-3 space-x-4 transition-all bg-white border border-gray-200 rounded-xl hover:bg-gray-50 dark:bg-gray-900 dark:border-white/10 dark:hover:bg-white/5 group">

                <div class="flex items-center justify-center w-10 h-10 bg-purple-50 rounded-lg group-hover:scale-105 transition-transform dark:bg-purple-400/10">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5 text-purple-600 dark:text-purple-400">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 013.75 9.375v-4.5zM3.75 14.625c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 01-1.125-1.125v-4.5zM13.5 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0113.5 9.375v-4.5z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 6.75h.75v.75h-.75v-.75zM6.75 16.5h.75v.75h-.75v-.75zM16.5 6.75h.75v.75h-.75v-.75zM13.5 13.5h.75v.75h-.75v-.75zM13.5 19.5h.75v.75h-.75v-.75zM19.5 13.5h.75v.75h-.75v-.75zM19.5 19.5h.75v.75h-.75v-.75zM16.5 16.5h.75v.75h-.75v-.75z" />
                    </svg>
                </div>

                <div class="flex-1">
                    <h3 class="text-sm font-bold text-gray-950 dark:text-white group-hover:text-purple-600 transition-colors">
                        QR Scanner
                    </h3>
                    <p class="text-xs text-gray-500 dark:text-gray-400">Open terminal</p>
                </div>

                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4 text-gray-400 group-hover:text-purple-600">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                </svg>
            </a>

        </div>
    </x-filament::section>
</x-filament-widgets::widget>