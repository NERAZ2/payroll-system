<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - Payroll System</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root{--navy:#0f172a;--hijau:#047857;--abu:#64748b;--garis:#e2e8f0;--bg:#f8fafc}
        *{box-sizing:border-box;margin:0;padding:0}
        body{font:13px Inter,sans-serif;color:var(--navy);background:var(--bg)}
        button{font:600 14px Inter,sans-serif;background:var(--hijau);color:#fff;border:0;border-radius:8px;padding:12px 24px;cursor:pointer;width:100%}
        #login{display:grid;grid-template-columns:5fr 7fr;min-height:100vh}
        .brand{background:var(--navy);color:#fff;padding:64px;display:flex;flex-direction:column;justify-content:center;gap:16px}
        .brand h1{font-size:40px;line-height:1.15}
        .brand p{color:#94a3b8;font-size:15px}
        .card{background:#fff;border:1px solid var(--garis);border-radius:12px}
        #formLogin{margin:auto;width:min(440px,90%);display:grid;gap:18px;padding:40px}
        #formLogin h1{font-size:24px}
        #formLogin p{color:var(--abu)}
        label{display:grid;gap:6px;font-weight:500}
        input{font:14px Inter,sans-serif;padding:12px;border:1px solid var(--garis);border-radius:8px;width:100%;background:#fff}
        .baris{display:flex;justify-content:space-between;align-items:center}
        .baris a{color:var(--hijau);text-decoration:none;font-weight:500}
        .alert-error{background:#fee2e2;color:#991b1b;border:1px solid #fca5a5;padding:10px 14px;border-radius:8px;font-weight:500}
        .alert-success{background:#dcfce7;color:#166534;border:1px solid #86efac;padding:10px 14px;border-radius:8px;font-weight:500}
        @media(max-width:700px){#login{grid-template-columns:1fr}.brand{padding:36px 24px}}
    </style>
</head>
<body>
    <section id="login">
        <div class="brand">
            <b>Payroll System</b>
            <h1>Gaji bulananmu, jelas dan transparan.</h1>
            <p>Masuk untuk melihat slip gaji, lembur, dan kehadiran.</p>
        </div>

        <form id="formLogin" class="card" action="{{ route('login.post') }}" method="POST">
            @csrf
            <div>
                <h1>Login Pegawai</h1>
                <p style="margin-top:4px">Gunakan NIK dan kata sandi akunmu.</p>
            </div>

            @if(session('error'))
                <div class="alert-error">{{ session('error') }}</div>
            @endif

            @if(session('success'))
                <div class="alert-success">{{ session('success') }}</div>
            @endif

            <label>NIK
                <input type="text" name="nik" placeholder="Masukkan NIK (contoh: ADM001)" required autofocus>
            </label>

            <label>Kata Sandi
                <input type="password" name="password" placeholder="Masukkan kata sandi (admin123)" required>
            </label>

            <div class="baris">
                <span style="display:flex;align-items:center;gap:6px">
                    <input type="checkbox" style="width:auto"> Ingat saya
                </span>
                <a href="{{ route('password.forgot') }}">Lupa kata sandi?</a>
            </div>

            <button type="submit">Masuk</button>
            <small style="color:var(--abu)">Belum punya akun? Hubungi admin HR.</small>
        </form>
    </section>
</body>
</html>
