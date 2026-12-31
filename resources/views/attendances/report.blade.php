@extends('layouts.app')
@section('title', 'Laporan Absensi - Payroll System')

@section('content')
<h1>Laporan Absensi</h1>

<div class="card">
    <h2>Filter</h2>
    <form action="{{ route('attendances.report') }}" method="GET" style="display:grid;gap:12px;max-width:320px">
        <label>Tanggal
            <input type="date" name="date" value="{{ $date }}">
        </label>
        <div>
            <button type="submit">Lihat Laporan</button>
        </div>
    </form>
</div>

<div class="card">
    <h2>Laporan Kehadiran</h2>
    <table>
        <thead>
            <tr>
                <th>Pegawai</th>
                <th>Tanggal</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($records as $rec)
                <tr>
                    <td><b>{{ $rec->employee->name }}</b><br><small style="color:var(--abu)">{{ $rec->employee->nip }}</small></td>
                    <td>{{ \Carbon\Carbon::parse($rec->date)->translatedFormat('d M Y') }}</td>
                    <td>
                        @if($rec->status === 'Hadir')
                            <span class="badge badge-hijau">Hadir</span>
                        @elseif($rec->status === 'Absen')
                            <span class="badge badge-merah">Absen</span>
                        @elseif($rec->status === 'Cuti')
                            <span class="badge badge-kuning">Cuti</span>
                        @else
                            <span class="badge badge-biru">Setengah Hari</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" style="text-align:center;color:var(--abu);padding:20px">Belum ada data absensi pada tanggal ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
