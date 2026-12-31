<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\PayrollController;
use App\Http\Controllers\PayslipController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\LeaveController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\AuthController;

use App\Models\Employee;
use App\Models\Payroll;
use App\Models\Attendance;
use App\Models\Leave;
use App\Models\Announcement;

// Halaman Login
Route::get('/', function () {
    return view('auth.login');
})->name('login');

Route::get('/login', function () {
    return view('auth.login');
});

// Lupa Sandi
Route::get('/forgot-password', [AuthController::class, 'showForgotForm'])->name('password.forgot');
Route::post('/forgot-password', [AuthController::class, 'resetPassword'])->name('password.reset.direct');

Route::post('/login', function (Request $request) {
    $nik = strtoupper(trim($request->input('nik')));
    $password = $request->input('password');

    // Demo login Admin
    if (str_starts_with($nik, 'ADM') && $password === 'admin123') {
        session(['role' => 'admin', 'user_name' => 'Admin HR', 'user_position' => 'Administrator']);
        return redirect()->route('payrolls.index');
    }

    // Login Pegawai (cek password di DB, fallback 'pegawai123' untuk data lama)
    $employee = Employee::where('nip', $nik)->first();
    if ($employee) {
        $passwordValid = $employee->password
            ? \Illuminate\Support\Facades\Hash::check($password, $employee->password)
            : ($password === 'pegawai123');

        if ($passwordValid) {
            session([
                'role' => 'pegawai',
                'employee_id' => $employee->id,
                'user_name' => $employee->name,
                'user_position' => 'Pegawai · ' . ($employee->department ?? 'Umum'),
            ]);
            return redirect()->route('pegawai.dashboard');
        }
    }

    return back()->with('error', 'NIK atau kata sandi salah.');
})->name('login.post');

Route::post('/logout', function () {
    session()->flush();
    return redirect()->route('login');
})->name('logout');

// ==================== ROUTE ADMIN ====================
Route::get('/employees', [EmployeeController::class, 'index'])->name('employees.index');
Route::post('/employees', [EmployeeController::class, 'store'])->name('employees.store');
Route::put('/employees/{employee}', [EmployeeController::class, 'update'])->name('employees.update');
Route::patch('/employees/{employee}/deactivate', [EmployeeController::class, 'deactivate'])->name('employees.deactivate');

Route::get('/payrolls', [PayrollController::class, 'index'])->name('payrolls.index');
Route::post('/payrolls/calculate', [PayrollController::class, 'calculate'])->name('payrolls.calculate');
Route::post('/payrolls/{payroll}/lock', [PayrollController::class, 'lock'])->name('payrolls.lock');

Route::get('/attendances', [AttendanceController::class, 'index'])->name('attendances.index');
Route::post('/attendances', [AttendanceController::class, 'store'])->name('attendances.store');
Route::get('/attendances/report', [AttendanceController::class, 'report'])->name('attendances.report');

Route::get('/leaves', [LeaveController::class, 'index'])->name('leaves.index');
Route::post('/leaves', [LeaveController::class, 'store'])->name('leaves.store');
Route::patch('/leaves/{leave}/status', [LeaveController::class, 'updateStatus'])->name('leaves.updateStatus');

Route::get('/announcements', [AnnouncementController::class, 'index'])->name('announcements.index');
Route::post('/announcements', [AnnouncementController::class, 'store'])->name('announcements.store');
Route::delete('/announcements/{announcement}', [AnnouncementController::class, 'destroy'])->name('announcements.destroy');

// ==================== ROUTE PEGAWAI ====================
Route::prefix('pegawai')->name('pegawai.')->group(function () {
    Route::get('/dashboard', function () {
        $empId = session('employee_id');
        $payrolls = Payroll::where('employee_id', $empId)->latest()->get();
        $attendances = Attendance::where('employee_id', $empId)->get();
        $hadir = $attendances->where('status', 'Hadir')->count();
        $total = $attendances->count();
        $persenHadir = $total > 0 ? round(($hadir / $total) * 100) : 0;
        return view('pegawai.dashboard', compact('payrolls', 'persenHadir'));
    })->name('dashboard');

    Route::get('/absensi', function () {
        $empId = session('employee_id');
        $attendances = Attendance::where('employee_id', $empId)->get()->keyBy(fn($a) => $a->date->format('j'));
        return view('pegawai.absensi', compact('attendances'));
    })->name('absensi');

    Route::get('/slip', function () {
        $empId = session('employee_id');
        $payroll = Payroll::with('payslip')->where('employee_id', $empId)->latest()->first();
        return view('pegawai.slip', compact('payroll'));
    })->name('slip');

    Route::get('/pendapatan', function () {
        $empId = session('employee_id');
        $employee = Employee::find($empId);
        $hadir = Attendance::where('employee_id', $empId)->where('status', 'Hadir')->count();
        return view('pegawai.pendapatan', compact('employee', 'hadir'));
    })->name('pendapatan');

    Route::get('/prediksi', function () {
        $empId = session('employee_id');
        $latest = Payroll::where('employee_id', $empId)->latest()->first();
        return view('pegawai.prediksi', compact('latest'));
    })->name('prediksi');

    Route::get('/cuti/ajukan', function () {
        return view('pegawai.ajukan-cuti');
    })->name('cuti.ajukan');

    Route::post('/cuti/ajukan', function (Request $request) {
        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'reason' => 'required|string|max:255',
        ]);
        Leave::create([
            'employee_id' => session('employee_id'),
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'reason' => $request->reason,
            'status' => 'Menunggu',
        ]);
        return redirect()->route('pegawai.cuti.riwayat')->with('success', 'Pengajuan cuti berhasil dikirim.');
    })->name('cuti.store');

    Route::get('/cuti/riwayat', function () {
        $leaves = Leave::where('employee_id', session('employee_id'))->latest()->get();
        return view('pegawai.riwayat-cuti', compact('leaves'));
    })->name('cuti.riwayat');

    Route::get('/pengumuman', function () {
        $announcements = Announcement::latest('date')->get();
        return view('pegawai.pengumuman', compact('announcements'));
    })->name('pengumuman');
});

// Verifikasi Publik Slip Gaji (Scan QR tanpa login)
Route::get('/verify/{token}', [PayslipController::class, 'verify'])->name('payslips.verify');
Route::get('/scanner', [PayslipController::class, 'scanner'])->name('payslips.scanner');
Route::get('/api/slip/{token}', [PayslipController::class, 'checkJson'])->name('payslips.check');