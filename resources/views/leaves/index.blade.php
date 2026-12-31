@extends('layouts.app')
@section('title', 'Kelola Cuti - Payroll System')

@section('content')
<h1>Kelola Cuti</h1>

<div class="card">
    <h2>Form Pengajuan Cuti</h2>
    <form action="{{ route('leaves.store') }}" method="POST">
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
            <label>Alasan
                <input type="text" name="reason" placeholder="Keperluan keluarga" required>
            </label>
            <label>Tanggal Mulai
                <input type="date" name="start_date" required>
            </label>
            <label>Tanggal Selesai
                <input type="date" name="end_date" required>
            </label>
        </div>
        <button type="submit">Kirim Pengajuan</button>
    </form>
</div>

<div class="card">
    <h2>Pengajuan Cuti</h2>
    <table>
        <thead>
            <tr>
                <th>Pegawai</th>
                <th>Tanggal</th>
                <th>Alasan</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($leaves as $leave)
                <tr>
                    <td><b>{{ $leave->employee->name }}</b><br><small style="color:var(--abu)">{{ $leave->employee->nip }}</small></td>
                    <td>{{ \Carbon\Carbon::parse($leave->start_date)->format('d M Y') }} – {{ \Carbon\Carbon::parse($leave->end_date)->format('d M Y') }}</td>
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
                    <td>
                        @if($leave->status === 'Menunggu')
                            <div style="display:flex;gap:6px">
                                <form action="{{ route('leaves.updateStatus', $leave) }}" method="POST">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="status" value="Disetujui">
                                    <button type="submit" class="btn-sm">Setujui</button>
                                </form>
                                <form action="{{ route('leaves.updateStatus', $leave) }}" method="POST">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="status" value="Ditolak">
                                    <button type="submit" class="btn-danger btn-sm">Tolak</button>
                                </form>
                            </div>
                        @else
                            <small style="color:var(--abu)">Selesai</small>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align:center;color:var(--abu);padding:20px">Belum ada pengajuan cuti.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
