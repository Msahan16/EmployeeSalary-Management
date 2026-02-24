<?php

namespace App\Livewire;

use Livewire\Component;

use App\Models\Employee;
use App\Models\DailyRecord;
use Carbon\Carbon;

class DailyRecordManager extends Component
{
    public $date;
    public $records = []; // [employee_id => ['hours' => 0, 'advance' => 0]]

    public function mount()
    {
        $this->date = Carbon::today()->format('Y-m-d');
        $this->loadRecords();
    }

    public function updatedDate()
    {
        $this->loadRecords();
    }

    public function loadRecords()
    {
        $employees = Employee::all();
        $existingRecords = DailyRecord::where('date', $this->date)->get()->keyBy('employee_id');

        $this->records = [];
        foreach ($employees as $employee) {
            $record = $existingRecords->get($employee->id);
            $this->records[$employee->id] = [
                'name' => $employee->name,
                'employee_id_display' => $employee->employee_id,
                'hours' => $record ? $record->hours_worked : 8, // default 8 hours
                'advance' => $record ? $record->advance_amount : 0,
            ];
        }
    }

    public function save()
    {
        foreach ($this->records as $employeeId => $data) {
            DailyRecord::updateOrCreate(
                ['employee_id' => $employeeId, 'date' => $this->date],
                [
                    'hours_worked' => $data['hours'] ?? 0,
                    'advance_amount' => $data['advance'] ?? 0,
                ]
            );
        }

        session()->flash('message', 'Daily records saved successfully for ' . $this->date);
    }

    public function render()
    {
        return view('livewire.daily-record-manager')->layout('components.layouts.app');
    }
}
