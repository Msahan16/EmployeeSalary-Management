<?php

namespace App\Livewire;

use Livewire\Component;

use App\Models\Employee;
use App\Models\DailyRecord;
use Carbon\Carbon;

class SalaryCalculator extends Component
{
    public $month;
    public $year;
    public $results = [];

    public function mount()
    {
        $this->month = Carbon::now()->month;
        $this->year = Carbon::now()->year;
        $this->calculate();
    }

    public function updatedMonth() { $this->calculate(); }
    public function updatedYear() { $this->calculate(); }

    public function calculate()
    {
        $employees = Employee::all();
        $this->results = [];

        foreach ($employees as $employee) {
            $records = DailyRecord::where('employee_id', $employee->id)
                ->whereMonth('date', $this->month)
                ->whereYear('date', $this->year)
                ->get();

            $totalEarned = 0;
            $totalAdvance = 0;
            $totalHours = 0;
            $totalOTHours = 0;

            foreach ($records as $record) {
                $hours = (float)$record->hours_worked;
                $dailyRate = (float)$employee->daily_salary;
                $otRate = (float)$employee->ot_hourly_rate;

                if ($hours <= 8) {
                    $earned = ($hours / 8) * $dailyRate;
                } else {
                    $earned = $dailyRate + ($hours - 8) * $otRate;
                    $totalOTHours += ($hours - 8);
                }

                $totalEarned += $earned;
                $totalAdvance += (float)$record->advance_amount;
                $totalHours += $hours;
            }

            $this->results[] = [
                'employee_id' => $employee->employee_id,
                'name' => $employee->name,
                'total_hours' => $totalHours,
                'ot_hours' => $totalOTHours,
                'gross_salary' => $totalEarned,
                'total_advance' => $totalAdvance,
                'net_salary' => $totalEarned - $totalAdvance,
            ];
        }
    }

    public function render()
    {
        return view('livewire.salary-calculator')->layout('components.layouts.app');
    }
}
