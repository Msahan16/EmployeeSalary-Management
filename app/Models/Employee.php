<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    protected $fillable = [
        'employee_id',
        'name',
        'phone',
        'daily_salary',
        'ot_hourly_rate',
    ];

    public function dailyRecords()
    {
        return $this->hasMany(DailyRecord::class);
    }
}
