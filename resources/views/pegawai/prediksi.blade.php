@extends('layouts.app')
@section('title', 'Prediksi Gaji - Payroll System')

@section('content')
<h1>Prediksi Gaji</h1>

<div class="card">
    <h2>Prediksi Gaji Bulan Depan</h2>
    <table>
        <thead>
            <tr>
                <th>Gaji Terakhir</th>
                <th>Periode</th>
                <th>Prediksi</th>
            </tr>
        </thead>
        <tbody>
            @php
                $gajiTerakhir = $latest ? $latest->net_salary : 6400000;
                $periode = $latest ? $latest->month . '/' . $latest->year : 'Mei 2026';
                $prediksi = round($gajiTerakhir * 1.03125); // simulasi naik ~3.1%
            @endphp
            <tr>
                <td>Rp {{ number_format($gajiTerakhir, 0, ',', '.') }}</td>
                <td>{{ $periode }}</td>
                <td><b>Rp {{ number_format($prediksi, 0, ',', '.') }}</b></td>
            </tr>
        </tbody>
    </table>
</div>
@endsection