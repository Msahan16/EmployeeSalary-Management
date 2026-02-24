<x-layouts.app>
    <div class="space-y-8">
        <!-- Hero Section -->
        <div class="bg-white dark:bg-slate-900 shadow-sm rounded-3xl p-8 lg:p-16 border dark:border-slate-800 relative overflow-hidden">
            <div class="absolute top-0 right-0 -m-20 h-64 w-64 bg-blue-50 dark:bg-blue-900/20 rounded-full blur-3xl"></div>
            
            <div class="relative z-10 text-center space-y-4">
                <h1 class="text-3xl lg:text-5xl font-black text-slate-900 dark:text-white tracking-tight">
                    Welcome to <span class="text-blue-700 dark:text-blue-400">SalaryPro</span>
                </h1>
                <p class="text-slate-500 dark:text-slate-400 text-lg max-w-2xl mx-auto font-medium">
                    The ultimate solution for managing employee attendance, advances, and professional payroll reports in one centralized dashboard.
                </p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-12">
                <a href="/employees" class="group bg-slate-50 dark:bg-slate-800/50 p-6 rounded-2xl border-2 border-transparent hover:border-blue-600 hover:bg-white dark:hover:bg-slate-800 transition-all duration-300">
                    <div class="h-14 w-14 bg-blue-100 dark:bg-blue-900/30 rounded-xl flex items-center justify-center text-blue-700 dark:text-blue-400 mb-4 group-hover:scale-110 transition-transform">
                        <span class="material-symbols-outlined text-3xl">badge</span>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 dark:text-white">Employees</h3>
                    <p class="text-slate-500 dark:text-slate-400 text-sm mt-2 font-medium">Add, edit, and maintain detailed records of your workforce and their pay scales.</p>
                </a>
                
                <a href="/daily-records" class="group bg-slate-50 dark:bg-slate-800/50 p-6 rounded-2xl border-2 border-transparent hover:border-blue-600 hover:bg-white dark:hover:bg-slate-800 transition-all duration-300">
                    <div class="h-14 w-14 bg-blue-100 dark:bg-blue-900/30 rounded-xl flex items-center justify-center text-blue-700 dark:text-blue-400 mb-4 group-hover:scale-110 transition-transform">
                        <span class="material-symbols-outlined text-3xl">today</span>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 dark:text-white">Attendance</h3>
                    <p class="text-slate-500 dark:text-slate-400 text-sm mt-2 font-medium">Record daily hours worked and track cash advances effortlessly on any device.</p>
                </a>
                
                <a href="/salary-calculator" class="group bg-slate-50 dark:bg-slate-800/50 p-6 rounded-2xl border-2 border-transparent hover:border-blue-600 hover:bg-white dark:hover:bg-slate-800 transition-all duration-300">
                    <div class="h-14 w-14 bg-blue-100 dark:bg-blue-900/30 rounded-xl flex items-center justify-center text-blue-700 dark:text-blue-400 mb-4 group-hover:scale-110 transition-transform">
                        <span class="material-symbols-outlined text-3xl">calculate</span>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 dark:text-white">Calculator</h3>
                    <p class="text-slate-500 dark:text-slate-400 text-sm mt-2 font-medium">Generate accurate salary reports with OT calculations and advance deductions.</p>
                </a>
            </div>
        </div>

        <!-- Quick Stats placeholder -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white dark:bg-slate-900 p-6 rounded-2xl shadow-sm border dark:border-slate-800">
                <p class="text-[10px] font-black uppercase tracking-widest text-slate-600 dark:text-slate-400">Total Force</p>
                <p class="text-2xl font-black text-slate-900 dark:text-white mt-1">Active</p>
            </div>
            <div class="bg-white dark:bg-slate-900 p-6 rounded-2xl shadow-sm border dark:border-slate-800 text-blue-700 dark:text-blue-400">
                <p class="text-[10px] font-black uppercase tracking-widest text-slate-600 dark:text-slate-400">System State</p>
                <p class="text-2xl font-black mt-1 uppercase">Healthy</p>
            </div>
        </div>
    </div>
</x-layouts.app>
