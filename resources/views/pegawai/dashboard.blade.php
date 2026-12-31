@extends('layouts.app')
@section('title', 'Dashboard Pegawai - Payroll System')

@section('content')
<h1>Dashboard</h1>

<div class="grid">
    <div class="card">
        <span class="label">Total Slip Gaji</span>
        <b class="angka">{{ $payrolls->count() }}</b>
    </div>
    <div class="card">
        <span class="label">Persentase Kehadiran</span>
        <b class="angka" style="color:var(--hijau)">{{ $persenHadir }}%</b>
    </div>
    <div class="card">
        <span class="label">Gaji Terakhir</span>
        <b class="angka">
            @if($payrolls->first())
                Rp {{ number_format($payrolls->first()->net_salary, 0, ',', '.') }}
            @else
                Rp 0
            @endif
        </b>
    </div>
</div>

<div class="card">
    <h2>Riwayat Slip Gaji Terbaru</h2>
    <table>
        <thead>
            <tr>
                <th>Periode</th>
                <th>Gaji Bersih</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($payrolls as $p)
                <tr>
                    <td>{{ $p->month }}/{{ $p->year }}</td>
                    <td><b>Rp {{ number_format($p->net_salary, 0, ',', '.') }}</b></td>
                    <td><span class="badge badge-hijau">{{ $p->status }}</span></td>
                    <td><a href="{{ route('pegawai.slip') }}" class="btn btn-sm btn-outline">Lihat Slip</a></td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" style="text-align:center;color:var(--abu);padding:20px">Belum ada data slip gaji.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection