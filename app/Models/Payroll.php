<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payroll extends Model
{
    protected $fillable = [
        'employee_id',
        'locked_by',
        'month',
        'year',
        'overtime_hours',
        'overtime_rate',
        'absence_days',
        'absence_deduction',
        'net_salary',
        'status',
        'locked_at',
    ];
        
    protected $casts = [
        'locked_at' => 'datetime',
        'overtime_rate' => 'decimal:2',
        'absence_deduction' => 'decimal:2',
        'net_salary' => 'decimal:2',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function lockedByUser()
    {
        return $this->belongsTo(User::class, 'locked_by');
    }

    public function anomalyLogs()
    {
        return $this->hasMany(AnomalyLog::class);
    }

    public function payslip()
    {
        return $this->hasOne(Payslip::class);
    }
        
}
