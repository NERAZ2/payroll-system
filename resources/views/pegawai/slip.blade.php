@extends('layouts.app')
@section('title', 'Slip Gaji Saya - Payroll System')

@section('content')
<h1>Slip Gaji Saya</h1>

@if($payroll)
    <div class="card">
        <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;margin-bottom:16px">
            <div>
                <h2 style="margin-bottom:4px">Slip Gaji Periode {{ $payroll->month }}/{{ $payroll->year }}</h2>
                <small style="color:var(--abu)">Status: <span class="badge badge-hijau">{{ $payroll->status }}</span></small>
            </div>
            <button type="button" class="btn-navy noprint" onclick="window.print()">Cetak / PDF</button>
        </div>

        <table>
            <tr><th style="width:40%">Nama Pegawai</th><td><b>{{ session('user_name') }}</b></td></tr>
            <tr><th>Jabatan</th><td>{{ session('user_position') }}</td></tr>
            <tr><th>Gaji Bersih</th><td><b style="color:var(--hijau);font-size:18px">Rp {{ number_format($payroll->net_salary, 0, ',', '.') }}</b></td></tr>
        </table>

        @if($payroll->payslip)
            <div style="margin-top:20px;padding-top:16px;border-top:1px solid var(--garis);display:flex;align-items:center;gap:16px;flex-wrap:wrap">
                <a href="{{ route('payslips.verify', $payroll->payslip->qr_token) }}" target="_blank" class="btn btn-sm">Buka Halaman Verifikasi QR</a>
                <small style="color:var(--abu)">Token: <code>{{ $payroll->payslip->qr_token }}</code></small>
            </div>
        @endif
    </div>
@else
    <div class="card" style="text-align:center;color:var(--abu);padding:40px">
        Belum ada slip gaji yang diterbitkan untuk akun Anda.
    </div>
@endif
@endsection