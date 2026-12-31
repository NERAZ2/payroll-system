@extends('layouts.app')
@section('title', 'Verifikasi Slip - Payroll System')

@section('content')
<h1>Verifikasi Slip</h1>

<style>
    #kamera{background:var(--navy);color:#fff;border-radius:8px;min-height:244px;margin-bottom:12px;overflow:hidden}
    #kamera p{padding:110px 16px;text-align:center}
    #hasil .ok{display:inline-block;background:#d1fae5;color:var(--hijau);padding:8px 12px;border-radius:8px;font-weight:600;margin-bottom:8px}
    #hasil dt{color:var(--abu);margin-top:12px}
    #hasil dd{font-weight:600;font-size:15px}
    .gagal{color:#c2660c;font-weight:600}
</style>

<div class="grid" style="grid-template-columns:repeat(auto-fit,minmax(300px,1fr));align-items:start">
    <div class="card">
        <h2>Scan QR</h2>
        <div id="kamera"><p>Arahkan QR slip ke kamera</p></div>
        <button type="button" onclick="nyalakanKamera()">Nyalakan Kamera</button>
        <label style="margin:14px 0 10px">Atau masukkan kode / token slip
            <input id="kode" placeholder="Tempel token QR dari slip gaji">
        </label>
        <button type="button" class="btn-navy" onclick="verifikasi(document.getElementById('kode').value)">Verifikasi</button>
    </div>

    <div class="card">
        <h2>Hasil Verifikasi</h2>
        <div id="hasil" style="color:var(--abu)">Belum ada slip yang diperiksa.</div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/html5-qrcode/2.3.8/html5-qrcode.min.js"></script>
<script>
    let pemindai;
    async function verifikasi(kode) {
        kode = kode.trim();
        if (!kode) return;
        if (kode.includes('/verify/')) {
            kode = kode.split('/verify/').pop().split(/[?#]/)[0];
        }
        const hasil = document.getElementById('hasil');
        hasil.innerHTML = 'Memeriksa data...';
        try {
            const res = await fetch(`/api/slip/${encodeURIComponent(kode)}`);
            const data = await res.json();
            if (!res.ok || !data.valid) {
                hasil.innerHTML = '<p class="gagal">Slip tidak ditemukan atau sudah diubah.</p>';
                return;
            }
            hasil.innerHTML = `
                <span class="ok">✓ Slip asli dan cocok dengan data</span>
                <dl>
                    <dt>Kode slip</dt><dd style="word-break:break-all">${data.token}</dd>
                    <dt>Pegawai</dt><dd>${data.employee}</dd>
                    <dt>Periode</dt><dd>${data.period}</dd>
                    <dt>Gaji bersih</dt><dd style="color:var(--hijau)">${data.net_salary}</dd>
                    <dt>Status</dt><dd>${data.status}</dd>
                </dl>
            `;
        } catch (e) {
            hasil.innerHTML = '<p class="gagal">Gagal terhubung ke server.</p>';
        }
    }
    function nyalakanKamera() {
        if (pemindai) return;
        document.getElementById('kamera').innerHTML = '';
        pemindai = new Html5Qrcode('kamera');
        pemindai.start({facingMode: 'environment'}, {fps: 10, qrbox: 180}, k => {
            verifikasi(k);
            matikanKamera();
        }).catch(() => {
            pemindai = null;
            document.getElementById('kamera').innerHTML = '<p>Kamera tidak bisa dibuka. Masukkan kode secara manual.</p>';
        });
    }
    function matikanKamera() {
        if (!pemindai) return;
        const p = pemindai;
        pemindai = null;
        p.stop().then(() => p.clear()).catch(() => {});
    }
</script>
@endsection
