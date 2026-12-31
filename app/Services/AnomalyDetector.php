<?php

namespace App\Services;

use App\Models\Payroll;
use App\Models\AnomalyLog;

class AnomalyDetector
{
    public function detectAnomalies(Payroll $payroll): array
    {
        $anomalies = [];

        // Check for negative net salary
        if ($payroll->net_salary < 0) {
            $anomalies[] = [
                'type' => 'MINUS_SALARY',
                'message' => 'Gaji bersih tidak boleh minus (Rp ' . number_format($payroll->net_salary, 0, ',', '.') . ').',
            ];
        }

        // Check for unusually high overtime hours (e.g., more than 100 hours)
        $prevmonth = $payroll->month == 1 ? 12 : $payroll->month - 1;
        $prevyear = $payroll->month == 1 ? $payroll->year - 1 : $payroll->year;

        $prevPayroll = Payroll::where('employee_id', $payroll->employee_id)
            ->where('month', $prevmonth)
            ->where('year', $prevyear)
            ->first();
        if ($prevPayroll && $prevPayroll->overtime_hours > 0) {
            $threshold = $prevPayroll->overtime_hours * 1.5; 
            if ($payroll->overtime_hours > $threshold) {
                $anomalies[] = [
                    'type' => 'OVERTIME_SPIKE',
                    'message' => "Lonjakan lembur > 50%: {$payroll->overtime_hours} jam (bulan lalu: {$prevPayroll->overtime_hours} jam).",
                ];
            }
        }

        // Check for duplicate payroll entries for the same employee and month/year
        $duplicateExist = Payroll::where('employee_id', $payroll->employee_id)
            ->where('month', $payroll->month)
            ->where('year', $payroll->year)
            ->where('id', '!=', $payroll->id)
            ->exists();

        if ($duplicateExist > 0) {
            $anomalies[] = [
                'type' => 'DUPLICATE',
                'message' => "Data gaji duplikat untuk periode {$payroll->month}/{$payroll->year}.",
            ];
        }

        // Log anomalies
        foreach ($anomalies as $anomaly) {
            AnomalyLog::create([
                'payroll_id' => $payroll->id,
                'type' => $anomaly['type'],
                'message' => $anomaly['message'],
                'is_resolved' => false,
            ]);
        }
        return $anomalies;
    }
}