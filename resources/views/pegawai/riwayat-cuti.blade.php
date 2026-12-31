@extends('layouts.app')
@section('title', 'Riwayat Cuti - Payroll System')

@section('content')
<h1>Riwayat Cuti</h1>

<div class="card">
    <h2>Riwayat Cuti</h2>
    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Alasan</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($leaves as $leave)
                <tr>
                    <td>{{ $leave->start_date->format('d') }}–{{ $leave->end_date->format('d M Y') }}</td>
                    <td>{{ $leave->reason }}</td>
                    <td>
                        @if($leave->status === 'Menunggu')
                            <span class="badge badge-kuning">Menunggu</span>
                        @elseif($leave->status === 'Disetujui')
                            <span class="badge badge-hijau">Disetujui</span>
                        @else
                            <span class="badge badge-merah">Ditolak</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" style="text-align:center;color:var(--abu);padding:20px">Belum ada riwayat pengajuan cuti.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection