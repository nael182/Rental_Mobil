<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Mobil</title>
    <style>
        body{font-family:Segoe UI, Tahoma, Geneva, Verdana, sans-serif;padding:20px;background:#f7fafc}
        .wrap{max-width:1100px;margin:auto}
        .search{display:flex;gap:8px;margin-bottom:18px}
        input[type=text]{flex:1;padding:10px;border-radius:8px;border:1px solid #e5e7eb}
        button{padding:10px 12px;background:#667eea;color:white;border:none;border-radius:8px}
        .grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:18px}
        .card{background:white;padding:12px;border-radius:8px;box-shadow:0 6px 18px rgba(0,0,0,0.04)}
        .card img{width:100%;height:140px;object-fit:cover;border-radius:6px}
        .price{color:#2c3e50;font-weight:700}
        .btn{display:inline-block;margin-top:8px;padding:8px 10px;background:#27ae60;color:white;border-radius:6px;text-decoration:none}
    </style>
</head>
<body>
<div class="wrap">
    <h1>Daftar Mobil Tersedia</h1>
    <form class="search" action="/cars" method="GET">
        <input type="text" name="q" placeholder="Cari nama atau plat nomor" value="{{ $q ?? '' }}">
        <button type="submit">Cari</button>
    </form>

    <div class="grid">
        @forelse($mobils as $mobil)
            <div class="card">
                @if(!empty($mobil->image))
                    <img src="{{ asset('uploads/'.$mobil->image) }}" alt="{{ $mobil->nama_mobil }}">
                @else
                    <div style="height:140px;background:#eef2ff;border-radius:6px;display:flex;align-items:center;justify-content:center;color:#7f8c8d">No Image</div>
                @endif
                <h3 style="margin-top:8px">{{ $mobil->nama_mobil }}</h3>
                <div class="price">Rp {{ number_format($mobil->harga_per_hari) }} / hari</div>
                @if(!empty($mobil->deskripsi))
                    <p style="color:#6b7280;font-size:13px;margin-top:8px">{{ \Illuminate\Support\Str::limit($mobil->deskripsi, 120) }}</p>
                @endif
                <div style="margin-top:6px">
                    <a class="btn" href="/cars/{{ $mobil->id }}">Lihat Detail</a>
                    <a class="btn" href="/pesan?mobil_id={{ $mobil->id }}" style="background:#667eea">Pesan</a>
                </div>
            </div>
        @empty
            <div>Tidak ada mobil tersedia.</div>
        @endforelse
    </div>
</div>
</body>
</html>
