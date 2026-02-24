<div>
    @if (session()->has('message'))
        <div class="mb-6 bg-blue-50 dark:bg-blue-900/30 border-l-4 border-blue-600 p-4 rounded-xl flex items-center justify-between">
            <div class="flex items-center gap-3">
                <span class="material-symbols-outlined text-blue-600 leading-none">check_circle</span>
                <p class="text-sm font-bold text-blue-700 dark:text-blue-300">{{ session('message') }}</p>
            </div>
            <button @click="$el.parentElement.remove()" class="text-blue-400 hover:text-blue-600">
                <span class="material-symbols-outlined text-sm">close</span>
            </button>
        </div>
    @endif

    <div class="flex flex-col lg:flex-row gap-8">
        <!-- Form Column -->
        <div class="w-full lg:w-80 flex-shrink-0">
            <div class="bg-white dark:bg-slate-900 shadow-sm rounded-3xl p-6 border dark:border-slate-800 sticky top-8">
                <div class="flex items-center gap-3 mb-6">
                    <div class="h-10 w-10 bg-blue-100 dark:bg-blue-900/30 rounded-xl flex items-center justify-center text-blue-700 dark:text-blue-400">
                        <span class="material-symbols-outlined">{{ $isEdit ? 'edit_note' : 'person_add' }}</span>
                    </div>
                    <h3 class="text-lg font-black text-slate-800 dark:text-white leading-none">
                        {{ $isEdit ? 'Update Details' : 'New Member' }}
                    </h3>
                </div>

                <form wire:submit.prevent="{{ $isEdit ? 'update' : 'store' }}" class="space-y-5">
                    <div class="space-y-1">
                        <label class="text-[10px] font-black uppercase tracking-widest text-slate-700 dark:text-slate-400 ml-1">Employee ID</label>
                        <input type="text" wire:model="employee_id" class="w-full bg-slate-50 dark:bg-slate-800 border-none rounded-xl focus:ring-2 focus:ring-blue-600 text-sm font-bold p-3 dark:text-white" placeholder="EMP-001">
                        @error('employee_id') <span class="text-red-500 text-[10px] font-bold mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div class="space-y-1">
                        <label class="text-[10px] font-black uppercase tracking-widest text-slate-700 dark:text-slate-400 ml-1">Full Name</label>
                        <input type="text" wire:model="name" class="w-full bg-slate-50 dark:bg-slate-800 border-none rounded-xl focus:ring-2 focus:ring-blue-600 text-sm font-bold p-3 dark:text-white" placeholder="John Doe">
                        @error('name') <span class="text-red-500 text-[10px] font-bold mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div class="space-y-1">
                        <label class="text-[10px] font-black uppercase tracking-widest text-slate-700 dark:text-slate-400 ml-1">Phone Number</label>
                        <input type="text" wire:model="phone" class="w-full bg-slate-50 dark:bg-slate-800 border-none rounded-xl focus:ring-2 focus:ring-blue-600 text-sm font-bold p-3 dark:text-white" placeholder="+92 3XX XXXXXXX">
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-1">
                            <label class="text-[10px] font-black uppercase tracking-widest text-slate-700 dark:text-slate-400 ml-1">Daily Salary</label>
                            <input type="number" step="0.01" wire:model="daily_salary" class="w-full bg-slate-50 dark:bg-slate-800 border-none rounded-xl focus:ring-2 focus:ring-blue-600 text-sm font-bold p-3 dark:text-white text-right">
                        </div>
                        <div class="space-y-1">
                            <label class="text-[10px] font-black uppercase tracking-widest text-slate-700 dark:text-slate-400 ml-1">OT Rate</label>
                            <input type="number" step="0.01" wire:model="ot_hourly_rate" class="w-full bg-slate-50 dark:bg-slate-800 border-none rounded-xl focus:ring-2 focus:ring-blue-600 text-sm font-bold p-3 dark:text-white text-right">
                        </div>
                    </div>

                    <div class="pt-4 flex flex-col gap-2">
                        <button type="submit" class="w-full bg-blue-700 hover:bg-blue-800 text-white font-black py-4 rounded-xl shadow-lg shadow-blue-700/20 transition-all uppercase tracking-widest text-xs">
                            {{ $isEdit ? 'Save Changes' : 'Register Now' }}
                        </button>
                        @if($isEdit)
                            <button type="button" wire:click="resetFields" class="w-full bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-400 font-bold py-3 rounded-xl hover:bg-slate-200 dark:hover:bg-slate-700 transition-all text-xs uppercase">
                                Cancel
                            </button>
                        @endif
                    </div>
                </form>
            </div>
        </div>

        <!-- List Column -->
        <div class="flex-1 space-y-6">
            <div class="bg-white dark:bg-slate-900 shadow-sm rounded-3xl border dark:border-slate-800 overflow-hidden">
                <!-- Desktop View -->
                <div class="hidden md:block">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="bg-slate-50 dark:bg-slate-800/50">
                                <th class="px-6 py-4 text-[10px] font-black uppercase tracking-widest text-slate-800 dark:text-slate-200">Identity</th>
                                <th class="px-6 py-4 text-[10px] font-black uppercase tracking-widest text-slate-800 dark:text-slate-200">Pay Structure</th>
                                <th class="px-6 py-4 text-right text-[10px] font-black uppercase tracking-widest text-slate-800 dark:text-slate-200">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y dark:divide-slate-800">
                            @foreach($employees as $employee)
                                <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-800/30 transition-colors">
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            <div class="h-10 w-10 bg-blue-50 dark:bg-blue-900/20 rounded-lg flex items-center justify-center text-blue-600 dark:text-blue-400">
                                                <span class="material-symbols-outlined">person</span>
                                            </div>
                                            <div>
                                                <p class="font-bold text-slate-800 dark:text-white leading-none">{{ $employee->name }}</p>
                                                <p class="text-[10px] font-black text-blue-600 dark:text-blue-400 mt-1 uppercase tracking-tighter">{{ $employee->employee_id }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-4">
                                            <div>
                                                <span class="text-[9px] font-black uppercase text-slate-600 dark:text-slate-400 block leading-none">Daily</span>
                                                <span class="text-sm font-bold text-slate-700 dark:text-slate-200">Rs.{{ number_format($employee->daily_salary, 0) }}</span>
                                            </div>
                                            <div class="h-8 w-px bg-slate-200 dark:bg-slate-800"></div>
                                            <div>
                                                <span class="text-[9px] font-black uppercase text-slate-600 dark:text-slate-400 block leading-none">OT/Hr</span>
                                                <span class="text-sm font-bold text-blue-600 dark:text-blue-400">Rs.{{ number_format($employee->ot_hourly_rate, 0) }}</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <div class="flex items-center justify-end gap-2">
                                            <button wire:click="edit({{ $employee->id }})" class="p-2 text-slate-400 hover:text-blue-600 hover:bg-blue-50 dark:hover:bg-blue-900/20 rounded-lg transition-all">
                                                <span class="material-symbols-outlined text-xl">edit_square</span>
                                            </button>
                                            <button onclick="confirm('Delete member?') || event.stopImmediatePropagation()" wire:click="delete({{ $employee->id }})" class="p-2 text-slate-400 hover:text-red-600 hover:bg-red-50 dark:hover:bg-red-900/20 rounded-lg transition-all">
                                                <span class="material-symbols-outlined text-xl">delete</span>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    @if(count($employees) === 0)
                        <div class="p-20 text-center">
                            <span class="material-symbols-outlined text-6xl text-slate-200 dark:text-slate-800">group_off</span>
                            <p class="text-slate-400 font-bold mt-4">No employees registered yet.</p>
                        </div>
                    @endif
                </div>

                <!-- Mobile View -->
                <div class="md:hidden divide-y dark:divide-slate-800">
                    @foreach($employees as $employee)
                        <div class="p-5 flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <div class="h-12 w-12 bg-blue-50 dark:bg-blue-900/20 rounded-2xl flex items-center justify-center text-blue-600">
                                    <span class="material-symbols-outlined">person</span>
                                </div>
                                <div>
                                    <p class="font-black text-slate-800 dark:text-white leading-none">{{ $employee->name }}</p>
                                    <p class="text-[10px] font-bold text-blue-600 mt-1 uppercase">{{ $employee->employee_id }}</p>
                                </div>
                            </div>
                            <div class="flex gap-2">
                                <button wire:click="edit({{ $employee->id }})" class="h-10 w-10 bg-slate-50 dark:bg-slate-800 rounded-xl flex items-center justify-center text-slate-400 hover:text-blue-600">
                                    <span class="material-symbols-outlined text-lg">edit</span>
                                </button>
                                <button onclick="confirm('Delete?') || event.stopImmediatePropagation()" wire:click="delete({{ $employee->id }})" class="h-10 w-10 bg-slate-50 dark:bg-slate-800 rounded-xl flex items-center justify-center text-slate-400 hover:text-red-600">
                                    <span class="material-symbols-outlined text-lg">delete</span>
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
