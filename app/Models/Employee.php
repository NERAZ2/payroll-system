<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    protected $fillable = [
        'nip',
        'password',
        'name',
        'department',
        'position',
        'base_salary',
        'fixed_allowance',
        'is_active',
    ];

    protected $casts = [
        'base_salary' => 'decimal:2',
        'fixed_allowance' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function payrolls()
    {
        return $this->hasMany(Payroll::class);
    }
}
