<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Employee;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $date = $request->input('date', date('Y-m-d'));
        $employees = Employee::where('is_active', true)->orderBy('name')->get();
        $attendances = Attendance::whereDate('date', $date)->get()->keyBy('employee_id');

        return view('attendances.index', compact('date', 'employees', 'attendances'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'statuses' => 'required|array',
            'statuses.*' => 'in:Hadir,Absen,Cuti,Setengah Hari',
        ]);

        $formattedDate = Carbon::parse($request->date)->format('Y-m-d');

        foreach ($request->statuses as $employeeId => $status) {
            $attendance = Attendance::where('employee_id', $employeeId)
                ->whereDate('date', $formattedDate)
                ->first();

            if ($attendance) {
                $attendance->update(['status' => $status]);
            } else {
                Attendance::create([
                    'employee_id' => $employeeId,
                    'date' => $formattedDate,
                    'status' => $status,
                ]);
            }
        }

        return back()->with('success', 'Absensi tanggal ' . $formattedDate . ' berhasil disimpan.');
    }

    public function report(Request $request)
    {
        $date = $request->input('date', date('Y-m-d'));
        $records = Attendance::with('employee')
            ->whereDate('date', $date)
            ->orderBy('employee_id')
            ->get();

        return view('attendances.report', compact('date', 'records'));
    }
}