<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Mobil - Admin</title>
    <style>
        body{font-family:Segoe UI, Tahoma, Geneva, Verdana, sans-serif;background:linear-gradient(135deg,#667eea 0%,#764ba2 100%);min-height:100vh;padding:30px}
        .card{background:white;padding:30px;border-radius:12px;max-width:700px;margin:auto;box-shadow:0 10px 30px rgba(0,0,0,0.1)}
        label{display:block;margin-bottom:8px;font-weight:600}
        input,textarea{width:100%;padding:10px;border-radius:8px;border:2px solid #eef2ff;margin-bottom:15px}
        .btn{padding:12px 18px;border-radius:8px;border:none;background:#667eea;color:white;font-weight:700;cursor:pointer}
        .back{display:inline-block;margin-top:12px;color:#667eea}
    </style>
</head>
<body>
<div class="card">
    <h2>✏️ Edit Mobil</h2>

    @if ($errors->any())
        <div style="background:#ffe5e5;padding:10px;border-left:4px solid #e74c3c;margin-bottom:12px">
            <strong>Terjadi kesalahan:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="/admin/mobil/{{ $mobil->id }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <label>Nama Mobil</label>
        <input type="text" name="nama_mobil" value="{{ old('nama_mobil', $mobil->nama_mobil) }}" required>

        <label>Plat Nomor</label>
        <input type="text" name="plat_nomor" value="{{ old('plat_nomor', $mobil->plat_nomor) }}" required>

        <label>Harga per Hari (angka)</label>
        <input type="number" name="harga_per_hari" value="{{ old('harga_per_hari', $mobil->harga_per_hari) }}" required>

        <label>Gambar Mobil (unggah untuk mengganti)</label>
        @if(!empty($mobil->image))
            <div style="margin-bottom:8px"><img src="{{ asset('uploads/'.$mobil->image) }}" style="width:180px;height:110px;object-fit:cover;border-radius:6px" alt="{{ $mobil->nama_mobil }}"></div>
        @endif
        <input type="file" name="image" accept="image/*">

        <label>Deskripsi (opsional)</label>
        <textarea name="deskripsi" rows="4">{{ old('deskripsi', $mobil->deskripsi) }}</textarea>

        <button class="btn" type="submit">Simpan Perubahan</button>
    </form>

    <a href="/admin/mobil" class="back">⬅ Kembali ke Data Mobil</a>
</div>
</body>
</html>
