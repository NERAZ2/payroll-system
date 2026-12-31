<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Hash;
use App\Models\Employee;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function index()
    {
        $employees = Employee::orderBy('name')->get();
        return view('employees.index', compact('employees'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nip' => 'required|unique:employees,nip',
            'name' => 'required|string|max:255',
            'department' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'base_salary' => 'required|numeric|min:0',
            'fixed_allowance' => 'nullable|numeric|min:0',
        ]);

        $data['fixed_allowance'] = $data['fixed_allowance'] ?? 0;
        $data['is_active'] = true;
        $data['password'] = Hash::make($request->filled('password') ? $request->password : 'pegawai123');

        Employee::create($data);

        return redirect()->back()->with('success', 'Pegawai berhasil ditambahkan.');
    }

    public function update(Request $request, Employee $employee)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'department' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'base_salary' => 'required|numeric|min:0',
            'fixed_allowance' => 'nullable|numeric|min:0',
        ]);

        $employee->update($data);

        return redirect()->back()->with('success', 'Data pegawai berhasil diperbarui.');
    }

    public function deactivate(Employee $employee)
    {
        $employee->update(['is_active' => false]);

        return redirect()->back()->with('success', 'Pegawai berhasil dinonaktifkan.');
    }
}
