<div>
    <div class="flex flex-col sm:flex-row sm:items-center justify-between mb-8 gap-4 px-1">
        <div class="flex items-center gap-3">
            <div class="h-12 w-12 bg-blue-100 dark:bg-blue-900/30 rounded-2xl flex items-center justify-center text-blue-700 dark:text-blue-400 shadow-sm border dark:border-slate-800">
                <span class="material-symbols-outlined text-3xl">event_available</span>
            </div>
            <div>
                <h2 class="text-2xl font-black text-slate-800 dark:text-white tracking-tight leading-none">Attendance Log</h2>
                <p class="text-[10px] font-bold text-slate-600 dark:text-slate-400 mt-1 uppercase tracking-widest">Daily Operations</p>
            </div>
        </div>
        
        <div class="bg-white dark:bg-slate-900 p-2 rounded-2xl shadow-sm border dark:border-slate-800 flex items-center gap-2">
            <span class="material-symbols-outlined text-slate-400 ml-2">calendar_month</span>
            <input type="date" wire:model.live="date" class="bg-transparent border-none focus:ring-0 text-sm font-black text-slate-700 dark:text-slate-200">
        </div>
    </div>

    @if (session()->has('message'))
        <div class="mb-6 bg-blue-50 dark:bg-blue-900/30 border-l-4 border-blue-600 p-4 rounded-xl flex items-center justify-between shadow-sm">
            <div class="flex items-center gap-3">
                <span class="material-symbols-outlined text-blue-600">check_circle</span>
                <p class="text-sm font-bold text-blue-700 dark:text-blue-300">{{ session('message') }}</p>
            </div>
            <button @click="$el.parentElement.remove()" class="text-blue-400">
                <span class="material-symbols-outlined text-sm">close</span>
            </button>
        </div>
    @endif

    <div class="bg-white dark:bg-slate-900 shadow-sm rounded-3xl border dark:border-slate-800 overflow-hidden">
        <form wire:submit.prevent="save">
            <!-- Desktop View -->
            <div class="hidden md:block">
                <table class="w-full text-left">
                    <thead>
                        <tr class="bg-slate-50 dark:bg-slate-800/50">
                            <th class="px-8 py-5 text-[10px] font-black uppercase tracking-widest text-slate-800 dark:text-slate-200">Employee</th>
                            <th class="px-8 py-5 text-[10px] font-black uppercase tracking-widest text-slate-800 dark:text-slate-200 text-center">Work Duration</th>
                            <th class="px-8 py-5 text-[10px] font-black uppercase tracking-widest text-slate-800 dark:text-slate-200 text-right">Advance Disbursed</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y dark:divide-slate-800">
                        @foreach($records as $empId => $data)
                            <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-800/30 transition-colors">
                                <td class="px-8 py-5">
                                    <div class="flex items-center gap-3">
                                        <div class="h-10 w-10 bg-blue-50 dark:bg-blue-900/20 rounded-xl flex items-center justify-center text-blue-600 font-bold text-xs uppercase">
                                            {{ substr($data['name'], 0, 2) }}
                                        </div>
                                        <div>
                                            <p class="font-bold text-slate-800 dark:text-white leading-none">{{ $data['name'] }}</p>
                                            <p class="text-[10px] font-black text-slate-600 dark:text-slate-400 mt-1 uppercase">{{ $data['employee_id_display'] }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-8 py-5">
                                    <div class="flex justify-center">
                                        <div class="relative w-32 group">
                                            <input type="number" step="0.5" wire:model.defer="records.{{ $empId }}.hours" class="w-full bg-slate-50 dark:bg-slate-800 border-none rounded-xl focus:ring-2 focus:ring-blue-600 text-sm font-black p-3 text-center dark:text-white">
                                            <span class="absolute right-3 top-3.5 text-[10px] text-slate-600 dark:text-slate-400 font-black uppercase pointer-events-none group-focus-within:text-blue-600">Hrs</span>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-8 py-5">
                                    <div class="flex justify-end">
                                        <div class="relative w-40 group">
                                            <input type="number" step="0.01" wire:model.defer="records.{{ $empId }}.advance" class="w-full bg-slate-50 dark:bg-slate-800 border-none rounded-xl focus:ring-2 focus:ring-blue-600 text-sm font-black p-3 text-right text-indigo-700 dark:text-blue-400">
                                            <span class="absolute left-3 top-3.5 text-[10px] text-slate-600 dark:text-slate-400 font-black uppercase pointer-events-none group-focus-within:text-blue-600 italic">Rs.</span>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Mobile View -->
            <div class="md:hidden divide-y dark:divide-slate-800">
                @foreach($records as $empId => $data)
                    <div class="p-6 bg-white dark:bg-slate-900 space-y-4">
                        <div class="flex justify-between items-center">
                            <div class="flex items-center gap-3">
                                <div class="h-10 w-10 bg-blue-50 dark:bg-blue-900/20 rounded-xl flex items-center justify-center text-blue-600 font-bold text-xs uppercase">
                                    {{ substr($data['name'], 0, 2) }}
                                </div>
                                <div>
                                    <h4 class="text-base font-black text-slate-800 dark:text-white leading-none">{{ $data['name'] }}</h4>
                                    <span class="text-[10px] font-bold text-slate-400 uppercase">{{ $data['employee_id_display'] }}</span>
                                </div>
                            </div>
                            <div class="h-2.5 w-2.5 rounded-full {{ ($data['hours'] > 0 || $data['advance'] > 0) ? 'bg-blue-600 shadow-sm shadow-blue-500/50' : 'bg-slate-200 dark:bg-slate-700' }}"></div>
                        </div>
                        
                        <div class="grid grid-cols-2 gap-4">
                            <div class="space-y-1">
                                <label class="text-[9px] font-black text-slate-400 uppercase tracking-widest ml-1">Daily Hours</label>
                                <div class="relative">
                                    <input type="number" step="0.5" wire:model.defer="records.{{ $empId }}.hours" class="w-full bg-slate-50 dark:bg-slate-800 border-none rounded-xl focus:ring-2 focus:ring-blue-600 text-sm font-black p-4 text-center dark:text-white">
                                    <span class="absolute right-3 top-4.5 text-[8px] text-slate-400 font-black uppercase italic">h</span>
                                </div>
                            </div>
                            <div class="space-y-1">
                                <label class="text-[9px] font-black text-slate-400 uppercase tracking-widest ml-1">Advance Cash</label>
                                <div class="relative">
                                    <input type="number" step="0.01" wire:model.defer="records.{{ $empId }}.advance" class="w-full bg-slate-50 dark:bg-slate-800 border-none rounded-xl focus:ring-2 focus:ring-blue-600 text-sm font-black p-4 text-right text-blue-700 dark:text-blue-400">
                                    <span class="absolute left-3 top-4.5 text-[8px] text-slate-400 font-black uppercase italic leading-none">Rs.</span>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="p-4 lg:p-8 bg-slate-50 dark:bg-slate-800/50 border-t dark:border-slate-800">
                <button type="submit" class="w-full bg-blue-700 hover:bg-blue-800 text-white font-black py-5 rounded-2xl shadow-xl shadow-blue-700/20 transition-all flex items-center justify-center gap-3 uppercase tracking-widest text-sm">
                    <span class="material-symbols-outlined">save</span>
                    Commit All Records
                </button>
            </div>
        </form>
    </div>
</div>
