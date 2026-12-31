@extends('layouts.app')
@section('title', 'Payroll & Anomali - Payroll System')

@section('content')
<h1>Payroll & Deteksi Anomali</h1>

<div class="grid">
    <div class="card">
        <span class="label">Pegawai Aktif</span>
        <b class="angka">{{ $employees->count() }}</b>
    </div>
    <div class="card">
        <span class="label">Total Payroll</span>
        <b class="angka">{{ $payrolls->count() }}</b>
    </div>
    <div class="card">
        <span class="label">Anomali Terdeteksi</span>
        <b class="angka" style="color:{{ $payrolls->where('status', 'ANOMALI_TERDETEKSI')->count() > 0 ? '#dc2626' : 'var(--navy)' }}">
            {{ $payrolls->where('status', 'ANOMALI_TERDETEKSI')->count() }}
        </b>
    </div>
</div>

<div class="card">
    <h2>Hitung Gaji Bulanan</h2>
    <form action="{{ route('payrolls.calculate') }}" method="POST">
        @csrf
        <div class="form">
            <label>Pegawai
                <select name="employee_id" required>
                    <option value="">-- Pilih Pegawai --</option>
                    @foreach($employees as $emp)
                        <option value="{{ $emp->id }}">{{ $emp->nip }} - {{ $emp->name }}</option>
                    @endforeach
                </select>
            </label>
            <label>Bulan (1–12)
                <input type="number" name="month" min="1" max="12" value="{{ date('n') }}" required>
            </label>
            <label>Tahun
                <input type="number" name="year" min="2020" max="2100" value="{{ date('Y') }}" required>
            </label>
            <label>Jam Lembur
                <input type="number" name="overtime_hours" min="0" value="0" required>
            </label>
            <label>Tarif Lembur / Jam (Rp)
                <input type="number" name="overtime_rate" min="0" value="50000" required>
            </label>
            <label>Hari Absen
                <input type="number" name="absence_days" min="0" value="0" required>
            </label>
            <label>Potongan Absen / Hari (Rp)
                <input type="number" name="absence_deduction" min="0" value="100000" required>
            </label>
        </div>
        <button type="submit">Hitung & Cek Anomali</button>
    </form>
</div>

<div class="card">
    <h2>Daftar Payroll</h2>
    <table>
        <thead>
            <tr>
                <th>Pegawai</th>
                <th>Periode</th>
                <th>Gaji Bersih</th>
                <th>Status</th>
                <th>Keterangan Anomali</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($payrolls as $p)
                <tr>
                    <td><b>{{ $p->employee->name }}</b><br><small style="color:var(--abu)">{{ $p->employee->nip }}</small></td>
                    <td>{{ $p->month }}/{{ $p->year }}</td>
                    <td style="{{ $p->net_salary < 0 ? 'color:#dc2626;font-weight:700' : '' }}">
                        Rp {{ number_format($p->net_salary, 0, ',', '.') }}
                    </td>
                    <td>
                        @if($p->status === 'DRAFT')
                            <span class="badge badge-biru">DRAFT</span>
                        @elseif($p->status === 'ANOMALI_TERDETEKSI')
                            <span class="badge badge-merah">ANOMALI</span>
                        @else
                            <span class="badge badge-hijau">FINAL</span>
                        @endif
                    </td>
                    <td>
                        @if($p->anomalyLogs->where('is_resolved', false)->count() > 0)
                            <ul style="padding-left:16px;color:#991b1b;font-size:12px">
                                @foreach($p->anomalyLogs->where('is_resolved', false) as $log)
                                    <li><b>{{ $log->type }}:</b> {{ $log->message }}</li>
                                @endforeach
                            </ul>
                        @else
                            <span style="color:var(--abu)">-</span>
                        @endif
                    </td>
                    <td>
                        @if($p->status === 'DRAFT')
                            <form action="{{ route('payrolls.lock', $p) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn-navy btn-sm" onclick="return confirm('Kunci payroll ini menjadi FINAL?')">Kunci / Finalisasi</button>
                            </form>
                        @elseif($p->status === 'FINAL' && $p->payslip)
                            <a href="{{ route('payslips.verify', $p->payslip->qr_token) }}" target="_blank" class="btn btn-outline btn-sm">
                                Verifikasi QR
                            </a>
                        @else
                            <small style="color:var(--abu)">Perbaiki dulu</small>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align:center;color:var(--abu);padding:20px">Belum ada perhitungan gaji.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
