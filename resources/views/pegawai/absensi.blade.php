@extends('layouts.app')
@section('title', 'Absensi Saya - Payroll System')

@section('content')
<h1>Absensi Saya</h1>

<div class="card">
    <h2>Kalender Kehadiran Bulan Ini</h2>
    <div style="display:grid;grid-template-columns:repeat(7,1fr);gap:8px;margin-top:12px">
        @foreach(['Min','Sen','Sel','Rab','Kam','Jum','Sab'] as $hari)
            <div style="text-align:center;font-weight:600;color:var(--abu);padding:8px">{{ $hari }}</div>
        @endforeach

        @php
            $daysInMonth = \Carbon\Carbon::now()->daysInMonth;
        @endphp

        @for($d = 1; $d <= $daysInMonth; $d++)
            @php
                $att = $attendances[$d] ?? null;
                $bg = '#f8fafc';
                $color = 'var(--navy)';
                $label = '-';
                if ($att) {
                    if ($att->status === 'Hadir') { $bg = '#d1fae5'; $color = '#065f46'; $label = 'Hadir'; }
                    elseif ($att->status === 'Absen') { $bg = '#fee2e2'; $color = '#991b1b'; $label = 'Absen'; }
                    elseif ($att->status === 'Cuti') { $bg = '#fef3c7'; $color = '#92400e'; $label = 'Cuti'; }
                    else { $bg = '#dbeafe'; $color = '#1e40af'; $label = '1/2'; }
                }
            @endphp
            <div style="background:{{ $bg }};color:{{ $color }};border:1px solid var(--garis);border-radius:8px;padding:12px 6px;text-align:center">
                <b style="font-size:15px">{{ $d }}</b><br>
                <small style="font-size:10px;font-weight:600">{{ $label }}</small>
            </div>
        @endfor
    </div>
</div>
@endsection