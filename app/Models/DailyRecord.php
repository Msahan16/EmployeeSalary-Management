<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DailyRecord extends Model
{
    protected $fillable = [
        'employee_id',
        'date',
        'hours_worked',
        'advance_amount',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}
