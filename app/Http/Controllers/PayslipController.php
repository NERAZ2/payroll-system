<?php

namespace App\Http\Controllers;

use App\Models\Payslip;

class PayslipController extends Controller
{
    public function verify(string $token)
    {
        $payslip = Payslip::with(['payroll.employee'])
            ->where('qr_token', $token)
            ->first();

        return view('payslips.verify', [
            'valid' => (bool) $payslip,
            'payslip' => $payslip,
        ]);
    }

    public function scanner()
    {
        return view('payslips.scanner');
    }

    public function checkJson(string $token)
    {
        $payslip = Payslip::with(['payroll.employee'])
            ->where('qr_token', $token)
            ->first();

        if (!$payslip) {
            return response()->json(['valid' => false], 404);
        }

        return response()->json([
            'valid' => true,
            'token' => $payslip->qr_token,
            'employee' => $payslip->payroll->employee->name . ' (' . $payslip->payroll->employee->nip . ')',
            'period' => $payslip->payroll->month . '/' . $payslip->payroll->year,
            'net_salary' => 'Rp ' . number_format($payslip->payroll->net_salary, 0, ',', '.'), 'status' => $payslip->payroll->status,
        ]);
    }
}
