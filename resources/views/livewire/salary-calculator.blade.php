<div>
    <div class="flex flex-col sm:flex-row sm:items-center justify-between mb-8 gap-4 px-1 print:hidden">
        <div class="flex items-center gap-3">
            <div class="h-12 w-12 bg-blue-100 dark:bg-blue-900/30 rounded-2xl flex items-center justify-center text-blue-700 dark:text-blue-400 shadow-sm border dark:border-slate-800">
                <span class="material-symbols-outlined text-3xl">account_balance_wallet</span>
            </div>
            <div>
                <h2 class="text-2xl font-black text-slate-800 dark:text-white tracking-tight leading-none">Payroll Report</h2>
                <p class="text-[10px] font-bold text-slate-600 dark:text-slate-400 mt-1 uppercase tracking-widest">Monthly Settlement</p>
            </div>
        </div>
        
        <div class="flex flex-col sm:flex-row gap-3">
            <div class="bg-white dark:bg-slate-900 p-2 rounded-2xl shadow-sm border dark:border-slate-800 flex items-center gap-2">
                <select wire:model.live="month" class="bg-transparent border-none focus:ring-0 text-sm font-black text-slate-700 dark:text-slate-200">
                    @foreach(range(1, 12) as $m)
                        <option value="{{ $m }}">{{ Carbon\Carbon::create()->month($m)->format('F') }}</option>
                    @endforeach
                </select>
                <div class="h-4 w-px bg-slate-200 dark:bg-slate-700"></div>
                <select wire:model.live="year" class="bg-transparent border-none focus:ring-0 text-sm font-black text-slate-700 dark:text-slate-200">
                    @foreach(range(date('Y')-5, date('Y')+1) as $y)
                        <option value="{{ $y }}">{{ $y }}</option>
                    @endforeach
                </select>
            </div>
            <button onclick="window.print()" class="bg-blue-700 hover:bg-blue-800 text-white font-black py-3 px-6 rounded-2xl shadow-lg shadow-blue-700/20 transition-all flex items-center justify-center gap-2 uppercase tracking-widest text-xs">
                <span class="material-symbols-outlined text-sm">print</span>
                Download
            </button>
        </div>
    </div>

    <!-- Stats summary at top -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 mb-8 print:hidden">
        <div class="bg-white dark:bg-slate-900 p-6 rounded-3xl border dark:border-slate-800 shadow-sm">
            <span class="text-[10px] font-black text-slate-600 dark:text-slate-400 uppercase tracking-widest block mb-2">Total Gross Pay</span>
            <span class="text-2xl font-black text-slate-900 dark:text-white">Rs.{{ number_format(collect($results)->sum('gross_salary'), 0) }}</span>
        </div>
        <div class="bg-white dark:bg-slate-900 p-6 rounded-3xl border dark:border-slate-800 shadow-sm">
            <span class="text-[10px] font-black text-slate-600 dark:text-slate-400 uppercase tracking-widest block mb-2">Total Advances</span>
            <span class="text-2xl font-black text-red-500">Rs.{{ number_format(collect($results)->sum('total_advance'), 0) }}</span>
        </div>
        <div class="bg-blue-700 p-6 rounded-3xl border-transparent shadow-xl shadow-blue-700/20">
            <span class="text-[10px] font-black text-blue-100 uppercase tracking-widest block mb-2">Net Disbursement</span>
            <span class="text-2xl font-black text-white">Rs.{{ number_format(collect($results)->sum('net_salary'), 0) }}</span>
        </div>
    </div>

    <div class="bg-white dark:bg-slate-900 shadow-sm rounded-3xl border dark:border-slate-800 overflow-hidden relative">
        <!-- Desktop View -->
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-slate-50 dark:bg-slate-800/50">
                        <th class="px-8 py-5 text-[10px] font-black uppercase tracking-widest text-slate-800 dark:text-slate-200">Employee Details</th>
                        <th class="px-8 py-5 text-[10px] font-black uppercase tracking-widest text-slate-800 dark:text-slate-200">Duration Metrics</th>
                        <th class="px-8 py-5 text-[10px] font-black uppercase tracking-widest text-slate-800 dark:text-slate-200 text-right">Financials</th>
                        <th class="px-8 py-5 text-[10px] font-black uppercase tracking-widest text-slate-800 dark:text-slate-200 text-right bg-blue-50/50 dark:bg-blue-900/10">Net Payable</th>
                    </tr>
                </thead>
                <tbody class="divide-y dark:divide-slate-800">
                    @forelse($results as $res)
                        <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-800/30 transition-colors">
                            <td class="px-8 py-5">
                                <div class="flex items-center gap-3">
                                    <div class="h-10 w-10 bg-blue-50 dark:bg-blue-900/20 rounded-xl flex items-center justify-center text-blue-600 font-bold">
                                        {{ substr($res['name'], 0, 1) }}
                                    </div>
                                    <div>
                                        <p class="font-bold text-slate-800 dark:text-white leading-none">{{ $res['name'] }}</p>
                                        <p class="text-[10px] font-black text-slate-600 dark:text-slate-400 mt-1 uppercase">{{ $res['employee_id'] }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-8 py-5">
                                <div class="flex items-center gap-4">
                                    <div>
                                        <span class="text-[9px] font-black uppercase text-slate-600 dark:text-slate-400 block leading-none">Standard</span>
                                        <span class="text-sm font-bold text-slate-700 dark:text-slate-200">{{ $res['total_hours'] }}h</span>
                                    </div>
                                    <div class="h-8 w-px bg-slate-200 dark:bg-slate-800"></div>
                                    <div>
                                        <span class="text-[9px] font-black uppercase text-slate-600 dark:text-slate-400 block leading-none">Overtime</span>
                                        <span class="text-sm font-bold text-blue-600 dark:text-blue-400">{{ $res['ot_hours'] }}h</span>
                                    </div>
                                </div>
                            </td>
                            <td class="px-8 py-5 text-right">
                                <div class="space-y-1">
                                    <p class="text-[10px] font-bold text-slate-400">Gross: Rs.{{ number_format($res['gross_salary'], 0) }}</p>
                                    <p class="text-[10px] font-bold text-red-500">Adv: -Rs.{{ number_format($res['total_advance'], 0) }}</p>
                                </div>
                            </td>
                            <td class="px-8 py-5 text-right bg-blue-50/30 dark:bg-blue-900/5">
                                <span class="text-lg font-black text-blue-700 dark:text-blue-300">Rs.{{ number_format($res['net_salary'], 2) }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-8 py-20 text-center text-slate-400 font-bold italic uppercase tracking-widest text-xs">No payroll data for this period.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Mobile View -->
        <div class="md:hidden divide-y dark:divide-slate-800">
            @foreach($results as $res)
                <div class="p-6 space-y-4">
                    <div class="flex justify-between items-start">
                        <div class="flex items-center gap-3">
                            <div class="h-10 w-10 bg-blue-50 dark:bg-blue-900/20 rounded-xl flex items-center justify-center text-blue-600 font-bold">
                                {{ substr($res['name'], 0, 1) }}
                            </div>
                            <div>
                                <h4 class="text-base font-black text-slate-900 dark:text-white leading-none">{{ $res['name'] }}</h4>
                                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-tighter">{{ $res['employee_id'] }}</span>
                            </div>
                        </div>
                        <div class="text-right">
                            <span class="text-[9px] font-black text-slate-400 uppercase block leading-none">Final Net</span>
                            <span class="text-xl font-black text-blue-700 dark:text-blue-400">Rs.{{ number_format($res['net_salary'], 0) }}</span>
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-3 gap-2 py-4 border-y dark:border-slate-800 border-slate-50">
                        <div class="text-center">
                            <span class="text-[9px] text-slate-400 font-bold uppercase block leading-none mb-1">Total</span>
                            <span class="text-sm font-black text-slate-800 dark:text-slate-200">{{ $res['total_hours'] }}h</span>
                        </div>
                        <div class="text-center border-x dark:border-slate-800 border-slate-50">
                            <span class="text-[9px] text-slate-400 font-bold uppercase block leading-none mb-1">OT</span>
                            <span class="text-sm font-black text-blue-600 dark:text-blue-400">{{ $res['ot_hours'] }}h</span>
                        </div>
                        <div class="text-center">
                            <span class="text-[9px] text-slate-400 font-bold uppercase block leading-none mb-1">Adv.</span>
                            <span class="text-sm font-black text-red-500">-{{ number_format($res['total_advance'], 0) }}</span>
                        </div>
                    </div>
                    
                    <div class="flex justify-between items-center text-[9px] font-black text-slate-400 tracking-widest uppercase">
                        <span>Gross: Rs.{{ number_format($res['gross_salary'], 0) }}</span>
                        <div class="flex items-center gap-1">
                            <span class="h-1.5 w-1.5 rounded-full bg-green-500"></span>
                            <span>Calculated</span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
