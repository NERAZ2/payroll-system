<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Verifikasi Slip Gaji - Payroll System</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
    <style>
        :root{--navy:#0f172a;--hijau:#047857;--abu:#64748b;--garis:#e2e8f0;--bg:#f8fafc}
        *{box-sizing:border-box;margin:0;padding:0}
        body{font:13px Inter,sans-serif;color:var(--navy);background:var(--bg);min-height:100vh;display:flex;align-items:center;justify-content:center;padding:24px}
        .card{background:#fff;border:1px solid var(--garis);border-radius:12px;width:min(520px,100%);overflow:hidden}
        .head-valid{background:var(--hijau);color:#fff;padding:20px 24px;text-align:center}
        .head-invalid{background:#dc2626;color:#fff;padding:20px 24px;text-align:center}
        .body{padding:24px}
        table{width:100%;border-collapse:collapse}
        th,td{padding:10px 0;border-bottom:1px solid var(--garis);text-align:left}
        th{color:var(--abu);font-weight:500;width:42%}
        .badge{display:inline-block;padding:4px 10px;border-radius:999px;font-size:11px;font-weight:600;background:#d1fae5;color:#065f46}
        code{background:#f1f5f9;padding:2px 6px;border-radius:4px;font-size:12px;word-break:break-all}
        #qr{margin:16px auto 8px;width:168px;height:168px}
        .btn{font:600 13px Inter,sans-serif;background:var(--navy);color:#fff;border:0;border-radius:8px;padding:10px 18px;cursor:pointer;margin-top:14px}
        @media print{.noprint{display:none!important}body{background:#fff;padding:0}.card{border:0;width:100%}}
    </style>
</head>
<body>
    <div class="card">
        @if($valid && $payslip)
            <div class="head-valid">
                <h2 style="font-size:18px">SLIP GAJI TERVERIFIKASI (ASLI)</h2>
            </div>
            <div class="body">
                <table>
                    <tr><th>NIP</th><td>{{ $payslip->payroll->employee->nip }}</td></tr>
                    <tr><th>Nama Pegawai</th><td><b>{{ $payslip->payroll->employee->name }}</b></td></tr>
                    <tr><th>Departemen / Jabatan</th><td>{{ $payslip->payroll->employee->department }} / {{ $payslip->payroll->employee->position }}</td></tr>
                    <tr><th>Periode</th><td>{{ $payslip->payroll->month }}/{{ $payslip->payroll->year }}</td></tr>
                    <tr><th>Gaji Bersih</th><td><b style="color:var(--hijau);font-size:16px">Rp {{ number_format($payslip->payroll->net_salary, 0, ',', '.') }}</b></td></tr>
                    <tr><th>Status</th><td><span class="badge">{{ $payslip->payroll->status }}</span></td></tr>
                    <tr><th>Waktu Dikunci</th><td>{{ $payslip->payroll->locked_at ? $payslip->payroll->locked_at->format('d M Y H:i') : '-' }}</td></tr>
                    <tr><th style="border-bottom:0">Token QR</th><td style="border-bottom:0"><code>{{ $payslip->qr_token }}</code></td></tr>
                </table>

                <div style="text-align:center;margin-top:16px">
                    <div id="qr"></div>
                    <small style="color:var(--abu)">Pindai untuk memastikan slip asli</small><br>
                    <button type="button" class="btn noprint" onclick="window.print()">Unduh / Cetak PDF</button>
                </div>
            </div>
            <script>
                new QRCode(document.getElementById('qr'), {
                    text: "https://youtu.be/QDia3e12czc?si=nAMs_Hdh7Ko0RBZt",
                    width: 168,
                    height: 168
                });
            </script>
        @else
            <div class="head-invalid">
                <h2 style="font-size:18px">SLIP GAJI TIDAK VALID</h2>
            </div>
            <div class="body" style="text-align:center;color:var(--abu)">
                <p>Token verifikasi tidak ditemukan di sistem atau sudah tidak berlaku.</p>
            </div>
        @endif
    </div>
</body>
</html>
