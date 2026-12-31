@extends('layouts.app')
@section('title', 'Pengumuman - Payroll System')

@section('content')
<h1>Pengumuman</h1>

<div class="card">
    <h2>Pengumuman Perusahaan</h2>
    <table>
        <thead>
            <tr>
                <th>Judul</th>
                <th>Tanggal</th>
                <th>Isi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($announcements as $item)
                <tr>
                    <td><b>{{ $item->title }}</b></td>
                    <td>{{ \Carbon\Carbon::parse($item->date)->translatedFormat('d M Y') }}</td>
                    <td>{{ $item->content }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" style="text-align:center;color:var(--abu);padding:20px">Belum ada pengumuman.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection