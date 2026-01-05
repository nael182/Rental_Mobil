<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Rental Mobil - Beranda</title>
    <style>
        body{font-family:Segoe UI, Tahoma, Geneva, Verdana, sans-serif;background:linear-gradient(135deg,#f8ffcf 0%,#f093fb 100%);min-height:100vh;display:flex;align-items:center;justify-content:center;padding:20px}
        .card{background:white;padding:30px;border-radius:16px;max-width:900px;width:100%;box-shadow:0 20px 60px rgba(0,0,0,0.12);display:grid;grid-template-columns:1fr 360px;gap:20px}
        h1{color:#2c3e50;margin-bottom:8px}
        p.lead{color:#6b7280;margin-bottom:18px}
        .btn{display:inline-block;padding:12px 18px;border-radius:10px;text-decoration:none;color:white;font-weight:700}
        .btn-primary{background:#667eea;margin-right:8px}
        .btn-ghost{background:#2c3e50}
        .side{background:#f7f9ff;padding:18px;border-radius:12px}
        .feature{margin-bottom:12px}
        .feature strong{display:block;color:#2c3e50}
        @media(max-width:880px){.card{grid-template-columns:1fr;}}
    </style>
</head>
<body>
<div class="card">
    <div>
        <h1>Rental Mobil — Siap Antar Petualanganmu!</h1>
        <p class="lead">Sewa mobil mudah, cepat, dan terpercaya. Masuk untuk memesan atau lihat daftar mobil tersedia.</p>

        <a class="btn btn-primary" href="/login">🚀 Masuk / Daftar</a>
        <a class="btn btn-ghost" href="/pesan">🔎 Cari Mobil</a>

        <hr style="margin:20px 0;border:none;border-top:1px solid #eef2ff">

        <h3>Keunggulan Kami</h3>
        <ul>
            <li>Proses pemesanan cepat</li>
            <li>Harga transparan per hari</li>
            <li>Tim support siap bantu</li>
        </ul>
    </div>

    <aside class="side">
        <div class="feature">
            <strong>👨‍💼 Admin</strong>
            <div>Masuk sebagai admin untuk kelola mobil dan pesanan.</div>
        </div>
        <div class="feature">
            <strong>👤 Pelanggan</strong>
            <div>Masuk sebagai pelanggan untuk pesan mobil dan cek riwayat.</div>
        </div>
        <div style="margin-top:14px;font-size:13px;color:#6b7280">Demo akun ada di halaman login.</div>
    </aside>
</div>
</body>
</html>