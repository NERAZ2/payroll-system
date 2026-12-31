<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showForgotForm()
    {
        return view('auth.forgot-password');
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'nip' => 'required|string',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $nip = strtoupper(trim($request->nip));
        $employee = Employee::where('nip', $nip)->first();

        if (!$employee) {
            return back()->withErrors([
                'nip' => 'NIK/NIP tidak ditemukan di sistem.',
            ])->withInput();
        }

        $employee->password = Hash::make($request->password);
        $employee->save();

        return redirect()->route('login')->with('success', 'Kata sandi berhasil diperbarui. Silakan login dengan sandi baru.');
    }
}