@extends('layouts.app')
@section('title', 'Pengumuman - Payroll System')

@section('content')
<h1>Pengumuman</h1>

<div class="card">
    <h2>Pengumuman Baru</h2>
    <form action="{{ route('announcements.store') }}" method="POST">
        @csrf
        <div class="form">
            <label>Judul
                <input type="text" name="title" placeholder="Judul pengumuman" required>
            </label>
            <label>Tanggal
                <input type="date" name="date" value="{{ date('Y-m-d') }}">
            </label>
        </div>
        <label style="margin-bottom:12px">Isi
            <textarea name="content" rows="3" placeholder="Tulis isi..." required></textarea>
        </label>
        <button type="submit">Terbitkan</button>
    </form>
</div>

<div class="card">
    <h2>Pengumuman Perusahaan</h2>
    <table>
        <thead>
            <tr>
                <th>Judul</th>
                <th>Tanggal</th>
                <th>Isi</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($announcements as $item)
                <tr>
                    <td><b>{{ $item->title }}</b></td>
                    <td>{{ \Carbon\Carbon::parse($item->date)->translatedFormat('d M Y') }}</td>
                    <td>{{ $item->content }}</td>
                    <td>
                        <form action="{{ route('announcements.destroy', $item) }}" method="POST">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn-danger btn-sm" onclick="return confirm('Hapus pengumuman ini?')">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" style="text-align:center;color:var(--abu);padding:20px">Belum ada pengumuman.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
