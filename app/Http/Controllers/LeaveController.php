<?php

namespace App\Http\Controllers;

use App\Models\Leave;
use App\Models\Employee;
use Illuminate\Http\Request;

class LeaveController extends Controller
{
    public function index()
    {
        $leaves = Leave::with('employee')->latest()->get();
        $employees = Employee::where('is_active', true)->orderBy('name')->get();

        return view('leaves.index', compact('leaves', 'employees'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'reason' => 'required|string|max:255',
        ]);

        Leave::create([
            'employee_id' => $request->employee_id,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'reason' => $request->reason,
            'status' => 'Menunggu',
        ]);

        return back()->with('success', 'Pengajuan cuti berhasil dikirim.');
    }

    public function updateStatus(Request $request, Leave $leave)
    {
        $request->validate([
            'status' => 'required|in:Disetujui,Ditolak',
        ]);

        $leave->update(['status' => $request->status]);

        return back()->with('success', 'Status cuti diperbarui menjadi ' . $request->status . '.');
    }
}
