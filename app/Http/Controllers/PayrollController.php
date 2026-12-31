<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Payroll;
use App\Models\Payslip;
use App\Services\AnomalyDetector;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class PayrollController extends Controller
{
    public function index()
    {
        $payrolls = Payroll::with(['employee', 'anomalyLogs', 'payslip'])
            ->orderByDesc('year')
            ->orderByDesc('month')
            ->get();

        $employees = Employee::where('is_active', true)->orderBy('name')->get();

        return view('payrolls.index', compact('payrolls', 'employees'));
    }

    public function calculate(Request $request, AnomalyDetector $detector)
    {
        $data = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'month' => 'required|integer|min:1|max:12',
            'year' => 'required|integer|min:2020|max:2100',
            'overtime_hours' => 'required|integer|min:0',
            'overtime_rate' => 'required|numeric|min:0',
            'absence_days' => 'required|integer|min:0',
            'absence_deduction' => 'required|numeric|min:0',
        ]);

        $employee = Employee::findOrFail($data['employee_id']);

        $overtimePay = $data['overtime_hours'] * $data['overtime_rate'];
        $totalDeduction = $data['absence_days'] * $data['absence_deduction'];
        $netSalary = ($employee->base_salary + $employee->fixed_allowance + $overtimePay) - $totalDeduction;

        $payroll = Payroll::updateOrCreate(
            [
                'employee_id' => $data['employee_id'],
                'month' => $data['month'],
                'year' => $data['year'],
            ],
            [
                'overtime_hours' => $data['overtime_hours'],
                'overtime_rate' => $data['overtime_rate'],
                'absence_days' => $data['absence_days'],
                'absence_deduction' => $data['absence_deduction'],
                'net_salary' => $netSalary,
            ]
        );

        // Jalankan pengecekan anomali otomatis
        $anomalies = $detector->validatePayroll($payroll);

        if (count($anomalies) > 0) {
            return redirect()->back()->with('warning', 'Anomali terdeteksi! Perbaiki data sebelum mengunci.');
        }

        return redirect()->back()->with('success', 'Gaji berhasil dihitung dan siap difinalisasi.');
    }

    public function lock(Payroll $payroll)
    {
        if ($payroll->status !== 'DRAFT') {
            return redirect()->back()->with('error', 'Payroll hanya bisa dikunci jika statusnya DRAFT dan bebas anomali.');
        }

        $payroll->update([
            'status' => 'FINAL',
            'locked_by' => Auth::id(),
            'locked_at' => now(),
        ]);

        // Otomatis buat token QR unik untuk verifikasi slip gaji
        Payslip::firstOrCreate(
            ['payroll_id' => $payroll->id],
            [
                'qr_token' => Str::random(32),
                'generated_at' => now(),
            ]
        );

        return redirect()->back()->with('success', 'Payroll berhasil difinalisasi dan token QR dibuat.');
    }
}
