<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Profil Saya</title>
    <style>
        body{font-family:Segoe UI, Tahoma, Geneva, Verdana, sans-serif;padding:20px;background:#f7fafc}
        .card{background:white;padding:20px;border-radius:10px;max-width:720px;margin:auto}
        label{display:block;margin-top:12px;font-weight:600}
        input{width:100%;padding:10px;margin-top:6px;border-radius:6px;border:1px solid #e5e7eb}
        button{margin-top:14px;padding:10px 16px;background:#667eea;color:white;border:none;border-radius:8px}
        .note{color:#6b7280;margin-bottom:10px}
    </style>
</head>
<body>
<div class="card">
    <h2>Profil Saya</h2>
    @if(session('success'))
        <div style="background:#d4edda;padding:10px;border-radius:6px;margin-bottom:12px;color:#155724">{{ session('success') }}</div>
    @endif

    <form action="/profile" method="POST">
        @csrf
        <label>Nama</label>
        <input type="text" name="nama" value="{{ $user->nama }}" required>

        <label>Email</label>
        <input type="email" name="email" value="{{ $user->email }}" required>

        <p class="note">Kosongkan kolom password jika tidak ingin mengubahnya.</p>
        <label>Password Baru</label>
        <input type="password" name="password">

        <label>Konfirmasi Password</label>
        <input type="password" name="password_confirmation">

        <button type="submit">Simpan Profil</button>
    </form>
</div>
</body>
</html>
