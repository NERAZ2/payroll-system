@extends('layouts.app')
@section('title', 'Data Pegawai - Payroll System')

@section('content')
<h1>Data Pegawai</h1>

<div class="grid">
    <div class="card">
        <span class="label">Total Pegawai</span>
        <b class="angka">{{ $employees->count() }}</b>
    </div>
    <div class="card">
        <span class="label">Pegawai Aktif</span>
        <b class="angka">{{ $employees->where('is_active', true)->count() }}</b>
    </div>
</div>

<div class="card">
    <h2>Tambah Pegawai</h2>
    <form action="{{ route('employees.store') }}" method="POST">
        @csrf
        <div class="form">
            <label>NIP
                <input type="text" name="nip" required placeholder="EMP001">
            </label>
            <label>Nama Lengkap
                <input type="text" name="name" required placeholder="Nama lengkap">
            </label>
            <label>Departemen
                <input type="text" name="department" required placeholder="IT / HR / Finance">
            </label>
            <label>Jabatan
                <input type="text" name="position" required placeholder="Staff / Manager">
            </label>
            <label>Gaji Pokok (Rp)
                <input type="number" name="base_salary" required min="0" placeholder="5000000">
            </label>
            <label>Tunjangan Tetap (Rp)
                <input type="number" name="fixed_allowance" min="0" value="0">
            </label>
            <label>Password Akun Login
                <input type="text" name="password" placeholder="Default: pegawai123">
            </label>
        </div>
        <button type="submit">Simpan Pegawai</button>
    </form>
</div>

<div class="card">
    <h2>Semua Pegawai</h2>
    <table>
        <thead>
            <tr>
                <th>NIP</th>
                <th>Nama</th>
                <th>Departemen / Jabatan</th>
                <th>Gaji Pokok</th>
                <th>Tunjangan</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($employees as $emp)
                <tr>
                    <td>{{ $emp->nip }}</td>
                    <td><b>{{ $emp->name }}</b></td>
                    <td>{{ $emp->department }}<br><small style="color:var(--abu)">{{ $emp->position }}</small></td>
                    <td>Rp {{ number_format($emp->base_salary, 0, ',', '.') }}</td>
                    <td>Rp {{ number_format($emp->fixed_allowance, 0, ',', '.') }}</td>
                    <td>
                        @if($emp->is_active)
                            <span class="badge badge-hijau">Aktif</span>
                        @else
                            <span class="badge badge-abu">Nonaktif</span>
                        @endif
                    </td>
                    <td>
                        @if($emp->is_active)
                            <form action="{{ route('employees.deactivate', $emp) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn-danger btn-sm" onclick="return confirm('Nonaktifkan pegawai ini?')">Nonaktifkan</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align:center;color:var(--abu);padding:20px">Belum ada data pegawai.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
