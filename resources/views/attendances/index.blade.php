@extends('layouts.app')
@section('title', 'Tandai Absensi - Payroll System')

@section('content')
<h1>Tandai Absensi</h1>

<div class="card">
    <h2>Filter Tanggal</h2>
    <form action="{{ route('attendances.index') }}" method="GET" style="display:flex;gap:12px;align-items:flex-end;flex-wrap:wrap">
        <label style="min-width:220px">Tanggal
            <input type="date" name="date" value="{{ $date }}" onchange="this.form.submit()">
        </label>
        <button type="submit" class="btn-navy">Tampilkan</button>
    </form>
</div>

<form action="{{ route('attendances.store') }}" method="POST">
    @csrf
    <input type="hidden" name="date" value="{{ $date }}">

    <div class="card">
        <h2>Tanggal: {{ \Carbon\Carbon::parse($date)->translatedFormat('d F Y') }}</h2>
        <table>
            <thead>
                <tr>
                    <th>Pegawai</th>
                    <th>Hadir</th>
                    <th>Absen</th>
                    <th>Cuti</th>
                    <th>Setengah Hari</th>
                </tr>
            </thead>
            <tbody>
                @forelse($employees as $emp)
                    @php
                        $current = $attendances[$emp->id]->status ?? 'Hadir';
                    @endphp
                    <tr>
                        <td><b>{{ $emp->name }}</b><br><small style="color:var(--abu)">{{ $emp->nip }}</small></td>
                        <td><input type="radio" name="statuses[{{ $emp->id }}]" value="Hadir" style="width:auto" {{ $current === 'Hadir' ? 'checked' : '' }}></td>
                        <td><input type="radio" name="statuses[{{ $emp->id }}]" value="Absen" style="width:auto" {{ $current === 'Absen' ? 'checked' : '' }}></td>
                        <td><input type="radio" name="statuses[{{ $emp->id }}]" value="Cuti" style="width:auto" {{ $current === 'Cuti' ? 'checked' : '' }}></td>
                        <td><input type="radio" name="statuses[{{ $emp->id }}]" value="Setengah Hari" style="width:auto" {{ $current === 'Setengah Hari' ? 'checked' : '' }}></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align:center;color:var(--abu);padding:20px">Belum ada pegawai aktif.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="card" style="margin-top:20px">
        <h2>Simpan absensi hari ini</h2>
        <button type="submit">Simpan Absensi</button>
    </div>
</form>
@endsection
