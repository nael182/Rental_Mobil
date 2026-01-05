<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Mobil - Admin</title>
    <style>
        body{font-family:Segoe UI, Tahoma, Geneva, Verdana, sans-serif;background:linear-gradient(135deg,#667eea 0%,#764ba2 100%);min-height:100vh;padding:30px}
        .card{background:white;padding:30px;border-radius:12px;max-width:700px;margin:auto;box-shadow:0 10px 30px rgba(0,0,0,0.1)}
        label{display:block;margin-bottom:8px;font-weight:600}
        input{width:100%;padding:10px;border-radius:8px;border:2px solid #eef2ff;margin-bottom:15px}
        .btn{padding:12px 18px;border-radius:8px;border:none;background:#667eea;color:white;font-weight:700;cursor:pointer}
        .back{display:inline-block;margin-top:12px;color:#667eea}
        .error{background:#ffe5e5;padding:10px;border-left:4px solid #e74c3c;margin-bottom:12px}
    </style>
</head>
<body>
<div class="card">
    <h2>➕ Tambah Mobil Baru</h2>

    @if ($errors->any())
        <div class="error">
            <strong>Terjadi kesalahan:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="/admin/mobil" method="POST" enctype="multipart/form-data">
        @csrf
        <label>Nama Mobil</label>
        <input type="text" name="nama_mobil" value="{{ old('nama_mobil') }}" required>

        <label>Plat Nomor</label>
        <input type="text" name="plat_nomor" value="{{ old('plat_nomor') }}" required>

        <label>Harga per Hari (angka)</label>
        <input type="number" name="harga_per_hari" value="{{ old('harga_per_hari') }}" required>

        <label>Gambar Mobil (opsional)</label>
        <input type="file" name="image" accept="image/*">

        <label>Deskripsi (opsional)</label>
        <textarea name="deskripsi" rows="4" style="width:100%;padding:10px;border-radius:8px;border:1px solid #eef2ff;margin-top:6px">{{ old('deskripsi') }}</textarea>

        <button class="btn" type="submit">Simpan Mobil</button>
    </form>

    <a href="/admin/mobil" class="back">⬅ Kembali ke Data Mobil</a>
</div>
</body>
</html>