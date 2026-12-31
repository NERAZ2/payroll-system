@extends('layouts.app')
@section('title', 'Ajukan Cuti - Payroll System')

@section('content')
<h1>Ajukan Cuti</h1>

<div class="card">
    <h2>Form Pengajuan Cuti</h2>
    <form action="{{ route('pegawai.cuti.store') }}" method="POST">
        @csrf
        <div class="form">
            <label>Tanggal Mulai
                <input type="date" name="start_date" required>
            </label>
            <label>Tanggal Selesai
                <input type="date" name="end_date" required>
            </label>
        </div>
        <label style="margin-bottom:16px">Alasan
            <input type="text" name="reason" placeholder="Keperluan keluarga" required>
        </label>
        <button type="submit">Kirim Pengajuan</button>
    </form>
</div>
@endsection