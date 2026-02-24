<?php

use Illuminate\Support\Facades\Route;

use App\Livewire\EmployeeManager;
use App\Livewire\DailyRecordManager;
use App\Livewire\SalaryCalculator;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/employees', EmployeeManager::class);
Route::get('/daily-records', DailyRecordManager::class);
Route::get('/salary-calculator', SalaryCalculator::class);
