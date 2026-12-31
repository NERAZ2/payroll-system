<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Payroll System')</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* ===== 1. WARNA & DASAR ===== */
        :root{--navy:#0f172a;--hijau:#047857;--abu:#64748b;--garis:#e2e8f0;--bg:#f8fafc}
        *{box-sizing:border-box;margin:0;padding:0}
        body{font:13px Inter,sans-serif;color:var(--navy);background:var(--bg);overflow-x:hidden}
        button,.btn{font:600 14px Inter,sans-serif;background:var(--hijau);color:#fff;border:0;border-radius:8px;padding:12px 24px;cursor:pointer;text-decoration:none;display:inline-block}
        .btn-navy{background:var(--navy)}
        .btn-danger{background:#dc2626}
        .btn-outline{background:#fff;color:var(--hijau);border:1px solid var(--hijau)}
        .btn-sm{padding:8px 14px;font-size:12px}

        /* ===== 2. SIDEBAR & ANIMASI ===== */
        #app{display:flex;min-height:100vh;position:relative}
        aside{
            width:240px;
            flex:none;
            background:var(--navy);
            color:#fff;
            padding:20px;
            display:flex;
            flex-direction:column;
            gap:6px;
            overflow:hidden;
            transition:width 0.35s cubic-bezier(0.4, 0, 0.2, 1), padding 0.35s ease, transform 0.35s cubic-bezier(0.4, 0, 0.2, 1);
            z-index:100;
        }
        aside h2{font-size:16px;margin:0;white-space:nowrap;transition:opacity 0.2s ease}
        aside small{color:#94a3b8;margin-bottom:8px;display:block;white-space:nowrap;transition:opacity 0.2s ease}
        aside nav{display:grid;gap:6px;transition:opacity 0.2s ease}
        aside a,.btn-keluar{
            color:#cbd5e1;
            text-decoration:none;
            padding:10px;
            border-radius:8px;
            font-weight:500;
            font-size:14px;
            display:block;
            background:transparent;
            border:0;
            text-align:left;
            width:100%;
            cursor:pointer;
            font-family:Inter,sans-serif;
            white-space:nowrap;
            transition:background 0.2s ease, color 0.2s ease;
        }
        aside a.aktif,aside a:hover,.btn-keluar:hover{background:var(--hijau);color:#fff}
        #burger{align-self:flex-start;background:#1e293b;padding:8px 12px;font-size:18px;border-radius:8px;flex:none}
        #burgerMobile{display:none;background:var(--navy);color:#fff;padding:8px 12px;font-size:18px;border-radius:8px}

        /* Saat sidebar ditutup (Desktop/Tablet) */
        aside.tutup{
            width:72px;
            padding:20px 12px;
        }
        aside.tutup h2,
        aside.tutup small,
        aside.tutup nav{
            opacity:0;
            pointer-events:none;
            display:none !important;
        }

        /* Backdrop gelap khusus HP */
        #backdrop{display:none;position:fixed;inset:0;background:rgba(15,23,42,0.5);z-index:90}
        #backdrop.show{display:block}

        /* ===== 3. MAIN & HEADER ===== */
        main{flex:1;min-width:0;display:flex;flex-direction:column}
        header{
            height:72px;
            background:#fff;
            border-bottom:1px solid var(--garis);
            display:flex;
            justify-content:flex-end;
            align-items:center;
            gap:12px;
            padding:0 40px;
        }
        .header-user{display:flex;align-items:center;gap:12px}
        .avatar{width:40px;height:40px;border-radius:50%;background:#a7f3d0;flex:none}
        header small{display:block;color:var(--abu)}

        /* ===== 4. KARTU, TABEL, FORM ===== */
        #konten{
            padding:40px;
            display:flex;
            flex-direction:column;
            gap:20px;
            width:100%;
            max-width:1440px;
            margin:0 auto;
        }
        h1{font-size:24px}h2{font-size:16px;margin-bottom:12px}
        .grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:16px}
        .card{background:#fff;border:1px solid var(--garis);border-radius:12px;padding:24px;overflow-x:auto}
        .card span.label{color:var(--abu);font-weight:500}
        .card b.angka{display:block;font-size:26px;margin-top:12px}
        table{width:100%;border-collapse:collapse;text-align:left}
        th,td{padding:14px 8px 10px 0;border-bottom:1px solid var(--garis);vertical-align:top}
        th{color:var(--abu)}
        .form{display:grid;grid-template-columns:1fr 1fr;gap:12px 16px;margin-bottom:12px}
        label{display:grid;gap:6px;font-weight:500}
        input,select,textarea{font:14px Inter,sans-serif;padding:12px;border:1px solid var(--garis);border-radius:8px;width:100%;background:#fff}

        /* ===== BADGE & ALERT ===== */
        .badge{display:inline-block;padding:4px 10px;border-radius:999px;font-size:11px;font-weight:600}
        .badge-hijau{background:#d1fae5;color:#065f46}
        .badge-biru{background:#dbeafe;color:#1e40af}
        .badge-merah{background:#fee2e2;color:#991b1b}
        .badge-kuning{background:#fef3c7;color:#92400e}
        .badge-abu{background:#f1f5f9;color:#475569}
        .alert{padding:12px 16px;border-radius:8px;font-weight:500}
        .alert-success{background:#d1fae5;color:#065f46;border:1px solid #6ee7b7}
        .alert-warning{background:#fef3c7;color:#92400e;border:1px solid #fcd34d}
        .alert-error{background:#fee2e2;color:#991b1b;border:1px solid #fca5a5}

        /* ===== MODAL KONFIRMASI KELUAR ===== */
        .modal-overlay{position:fixed;inset:0;background:rgba(15,23,42,0.6);display:none;align-items:center;justify-content:center;z-index:999}
        .modal-overlay.show{display:flex}
        .modal-box{background:#fff;border-radius:12px;padding:24px;width:min(360px,90%);box-shadow:0 20px 25px -5px rgba(0,0,0,0.1);text-align:center}
        .modal-box h3{font-size:18px;margin-bottom:8px}
        .modal-box p{color:var(--abu);margin-bottom:20px}
        .modal-actions{display:flex;gap:12px;justify-content:center}
        .modal-actions button{flex:1;padding:10px 16px}

        /* ===== 5. RESPONSIF SEMUA LAYAR ===== */
        /* TV / Layar Sangat Lebar */
        @media(min-width:1600px){
            body{font-size:15px}
            #konten{max-width:1600px;padding:48px}
            h1{font-size:28px}
        }
        /* Tablet */
        @media(max-width:1024px){
            #konten,header{padding-left:24px;padding-right:24px}
        }
        /* HP */
        @media(max-width:768px){
            aside{
                position:fixed;
                top:0;
                left:0;
                bottom:0;
                width:260px !important;
                transform:translateX(-100%);
                padding:20px !important;
            }
            aside.buka-mobile{
                transform:translateX(0);
            }
            aside.buka-mobile h2,
            aside.buka-mobile small,
            aside.buka-mobile nav{
                display:grid !important;
                opacity:1 !important;
                pointer-events:auto !important;
            }
            #burgerMobile{display:block}
            header{justify-content:space-between;padding:0 16px}
            #konten{padding:20px 16px}
            .form{grid-template-columns:1fr}
        }
        @media print{aside,header,.noprint,.modal-overlay,#backdrop{display:none!important}}
    </style>
</head>
<body>
<div id="app">
    <div id="backdrop" onclick="tutupSidebarMobile()"></div>

    <aside id="sidebar">
        <button id="burger" type="button" aria-label="Buka/tutup menu">☰</button>
        <h2>Payroll System</h2>
        <small>{{ session('role') === 'pegawai' ? 'Pegawai' : 'Admin' }}</small>
        <nav>
            @if(session('role') === 'pegawai')
                <a href="{{ route('pegawai.dashboard') }}" class="{{ request()->routeIs('pegawai.dashboard') ? 'aktif' : '' }}">Dashboard</a>
                <a href="{{ route('pegawai.absensi') }}" class="{{ request()->routeIs('pegawai.absensi') ? 'aktif' : '' }}">Absensi Saya</a>
                <a href="{{ route('pegawai.slip') }}" class="{{ request()->routeIs('pegawai.slip') ? 'aktif' : '' }}">Slip Gaji Saya</a>
                <a href="{{ route('pegawai.pendapatan') }}" class="{{ request()->routeIs('pegawai.pendapatan') ? 'aktif' : '' }}">Pendapatan Mingguan</a>
                <a href="{{ route('pegawai.prediksi') }}" class="{{ request()->routeIs('pegawai.prediksi') ? 'aktif' : '' }}">Prediksi Gaji</a>
                <a href="{{ route('pegawai.cuti.ajukan') }}" class="{{ request()->routeIs('pegawai.cuti.ajukan') ? 'aktif' : '' }}">Ajukan Cuti</a>
                <a href="{{ route('pegawai.cuti.riwayat') }}" class="{{ request()->routeIs('pegawai.cuti.riwayat') ? 'aktif' : '' }}">Riwayat Cuti</a>
                <a href="{{ route('pegawai.pengumuman') }}" class="{{ request()->routeIs('pegawai.pengumuman') ? 'aktif' : '' }}">Pengumuman</a>
            @else
                <a href="{{ route('payrolls.index') }}" class="{{ request()->routeIs('payrolls.*') ? 'aktif' : '' }}">Hitung Gaji & Slip</a>
                <a href="{{ route('employees.index') }}" class="{{ request()->routeIs('employees.*') ? 'aktif' : '' }}">Data Pegawai</a>
                <a href="{{ route('attendances.index') }}" class="{{ request()->routeIs('attendances.index') ? 'aktif' : '' }}">Tandai Absensi</a>
                <a href="{{ route('attendances.report') }}" class="{{ request()->routeIs('attendances.report') ? 'aktif' : '' }}">Laporan Absensi</a>
                <a href="{{ route('leaves.index') }}" class="{{ request()->routeIs('leaves.*') ? 'aktif' : '' }}">Kelola Cuti</a>
                <a href="{{ route('payslips.scanner') }}" class="{{ request()->routeIs('payslips.scanner') ? 'aktif' : '' }}">Verifikasi Slip</a>
                <a href="{{ route('announcements.index') }}" class="{{ request()->routeIs('announcements.*') ? 'aktif' : '' }}">Pengumuman</a>
            @endif
            <button type="button" class="btn-keluar" onclick="bukaModalKeluar()">Keluar</button>
        </nav>
    </aside>

    <main>
        <header>
            <button id="burgerMobile" type="button" aria-label="Buka menu">☰</button>
            <div class="header-user">
                <div class="avatar"></div>
                <div>
                    <b>{{ session('user_name', 'Admin HR') }}</b>
                    <small>{{ session('user_position', 'Administrator') }}</small>
                </div>
            </div>
        </header>

        <div id="konten">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if(session('warning'))
                <div class="alert alert-warning">{{ session('warning') }}</div>
            @endif
            @if(session('error'))
                <div class="alert alert-error">{{ session('error') }}</div>
            @endif
            @if($errors->any())
                <div class="alert alert-error">
                    <ul style="padding-left:18px">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </div>
    </main>
</div>

<!-- Modal Konfirmasi Keluar -->
<div id="modalKeluar" class="modal-overlay" onclick="tutupModalLuar(event)">
    <div class="modal-box">
        <h3>Yakin untuk keluar?</h3>
        <p>Kamu akan dikembalikan ke halaman login.</p>
        <div class="modal-actions">
            <button type="button" class="btn-outline" onclick="tutupModalKeluar()">Tidak</button>
            <form action="{{ route('logout') }}" method="POST" style="flex:1;margin:0">
                @csrf
                <button type="submit" class="btn-danger" style="width:100%">Ya</button>
            </form>
        </div>
    </div>
</div>

<script>
    const sidebar = document.getElementById('sidebar');
    const backdrop = document.getElementById('backdrop');

    document.getElementById('burger').addEventListener('click', () => {
        if (window.innerWidth <= 768) {
            tutupSidebarMobile();
        } else {
            sidebar.classList.toggle('tutup');
        }
    });

    document.getElementById('burgerMobile').addEventListener('click', () => {
        sidebar.classList.add('buka-mobile');
        backdrop.classList.add('show');
    });

    function tutupSidebarMobile() {
        sidebar.classList.remove('buka-mobile');
        backdrop.classList.remove('show');
    }

    function bukaModalKeluar() {
        document.getElementById('modalKeluar').classList.add('show');
    }

    function tutupModalKeluar() {
        document.getElementById('modalKeluar').classList.remove('show');
    }

    function tutupModalLuar(e) {
        if (e.target.id === 'modalKeluar') tutupModalKeluar();
    }
</script>
</body>
</html>