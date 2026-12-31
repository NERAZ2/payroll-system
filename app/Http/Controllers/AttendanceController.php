<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Employee;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    

    public function index(Request $request)
    {
        $date = $request->input('date', date('Y-m-d'));
        $employees = Employee::where('is_active', true)->orderBy('name')->get();
        $attendances = Attendance::where('date', $date)->get()->keyBy('employee_id');

        return view('attendances.index', compact('date', 'employees', 'attendances'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'statuses' => 'required|array',
            'statuses.*' => 'in:Hadir,Absen,Cuti,Setengah Hari',
        ]);

        foreach ($request->statuses as $employeeId => $status) {
            Attendance::updateOrCreate(
                ['employee_id' => $employeeId, 'date' => $request->date],
                ['status' => $status]
            );
        }

        return back()->with('success', 'Absensi tanggal ' . $request->date . ' berhasil disimpan.');
    }

    public function report(Request $request)
    {
        $date = $request->input('date', date('Y-m-d'));
        $records = Attendance::with('employee')
            ->where('date', $date)
            ->orderBy('employee_id')
            ->get();

        return view('attendances.report', compact('date', 'records'));
    }
}
