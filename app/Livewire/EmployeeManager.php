<?php

namespace App\Livewire;

use Livewire\Component;

use App\Models\Employee;

class EmployeeManager extends Component
{
    public $employees;
    public $employee_id, $name, $phone, $daily_salary, $ot_hourly_rate;
    public $selected_id;
    public $isEdit = false;

    protected $rules = [
        'employee_id' => 'required|unique:employees,employee_id',
        'name' => 'required',
        'daily_salary' => 'required|numeric',
        'ot_hourly_rate' => 'required|numeric',
    ];

    public function mount()
    {
        $this->fetchEmployees();
    }

    public function fetchEmployees()
    {
        $this->employees = Employee::all();
    }

    public function resetFields()
    {
        $this->employee_id = '';
        $this->name = '';
        $this->phone = '';
        $this->daily_salary = '';
        $this->ot_hourly_rate = '';
        $this->selected_id = null;
        $this->isEdit = false;
    }

    public function store()
    {
        $this->validate();

        Employee::create([
            'employee_id' => $this->employee_id,
            'name' => $this->name,
            'phone' => $this->phone,
            'daily_salary' => $this->daily_salary,
            'ot_hourly_rate' => $this->ot_hourly_rate,
        ]);

        session()->flash('message', 'Employee created successfully.');
        $this->resetFields();
        $this->fetchEmployees();
    }

    public function edit($id)
    {
        $employee = Employee::findOrFail($id);
        $this->selected_id = $id;
        $this->employee_id = $employee->employee_id;
        $this->name = $employee->name;
        $this->phone = $employee->phone;
        $this->daily_salary = $employee->daily_salary;
        $this->ot_hourly_rate = $employee->ot_hourly_rate;
        $this->isEdit = true;
    }

    public function update()
    {
        $this->validate([
            'employee_id' => 'required|unique:employees,employee_id,' . $this->selected_id,
            'name' => 'required',
            'daily_salary' => 'required|numeric',
            'ot_hourly_rate' => 'required|numeric',
        ]);

        $employee = Employee::findOrFail($this->selected_id);
        $employee->update([
            'employee_id' => $this->employee_id,
            'name' => $this->name,
            'phone' => $this->phone,
            'daily_salary' => $this->daily_salary,
            'ot_hourly_rate' => $this->ot_hourly_rate,
        ]);

        session()->flash('message', 'Employee updated successfully.');
        $this->resetFields();
        $this->fetchEmployees();
    }

    public function delete($id)
    {
        Employee::destroy($id);
        session()->flash('message', 'Employee deleted successfully.');
        $this->fetchEmployees();
    }

    public function render()
    {
        return view('livewire.employee-manager')->layout('components.layouts.app');
    }
}
