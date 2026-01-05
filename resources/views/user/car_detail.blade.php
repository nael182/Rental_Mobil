<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $mobil->nama_mobil }} - Detail</title>
    <style>
        body{font-family:Segoe UI, Tahoma, Geneva, Verdana, sans-serif;padding:20px;background:#f7fafc}
        .wrap{max-width:900px;margin:auto;background:white;padding:18px;border-radius:10px}
        .hero{display:flex;gap:18px}
        .hero img{width:380px;height:240px;object-fit:cover;border-radius:8px}
        .info h2{margin-top:0}
        .btn{display:inline-block;padding:10px 12px;background:#667eea;color:white;border-radius:8px;text-decoration:none}
    </style>
</head>
<body>
<div class="wrap">
    <div class="hero">
        @if(!empty($mobil->image))
            <img src="{{ asset('uploads/'.$mobil->image) }}" alt="{{ $mobil->nama_mobil }}">
        @else
            <div style="width:380px;height:240px;background:#eef2ff;border-radius:8px;display:flex;align-items:center;justify-content:center;color:#7f8c8d">No Image</div>
        @endif
        <div class="info">
            <h2>{{ $mobil->nama_mobil }}</h2>
            <div style="font-weight:700;color:#2c3e50">Rp {{ number_format($mobil->harga_per_hari) }} / hari</div>
            <p style="margin-top:10px">Plat: <strong>{{ $mobil->plat_nomor }}</strong></p>
            <p>Status: <strong>{{ ucfirst($mobil->status) }}</strong></p>
            @if(!empty($mobil->deskripsi))
                <div style="margin-top:12px;background:#f8f9fa;padding:10px;border-radius:8px;color:#374151">{{ $mobil->deskripsi }}</div>
            @endif
            <div style="margin-top:12px">
                <a class="btn" href="/pesan?mobil_id={{ $mobil->id }}">Pesan Sekarang</a>
                <a class="btn" href="/cars" style="background:#27ae60">Kembali</a>
            </div>
        </div>
    </div>
</div>
</body>
</html>
