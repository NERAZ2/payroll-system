@extends('layouts.app')
@section('title', 'Pendapatan Mingguan - Payroll System')

@section('content')
<h1>Pendapatan Mingguan</h1>

<div class="card">
    <h2>Ringkasan Pendapatan</h2>
    <table>
        <thead>
            <tr>
                <th>Pegawai</th>
                <th>Total Hadir</th>
                <th>Estimasi Pendapatan / Bulan</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><b>{{ $employee->name ?? session('user_name') }}</b></td>
                <td>{{ $hadir }} hari</td>
                <td><b style="color:var(--hijau)">Rp {{ number_format($employee->basic_salary ?? 0, 0, ',', '.') }}</b></td>
            </tr>
        </tbody>
    </table>
</div>
@endsection