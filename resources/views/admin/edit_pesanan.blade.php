<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Pesanan - Admin</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 0;
        }

        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            width: 250px;
            height: 100vh;
            background-color: #2c3e50;
            padding: 30px 20px;
            color: white;
            box-shadow: 2px 0 10px rgba(0,0,0,0.3);
            overflow-y: auto;
        }

        .sidebar h3 {
            margin-bottom: 30px;
            font-size: 20px;
            border-bottom: 2px solid #667eea;
            padding-bottom: 15px;
        }

        .sidebar-menu {
            list-style: none;
        }

        .sidebar-menu li {
            margin: 15px 0;
        }

        .sidebar-menu a {
            color: #ecf0f1;
            text-decoration: none;
            padding: 12px 15px;
            display: block;
            border-radius: 5px;
            transition: all 0.3s;
        }

        .sidebar-menu a:hover {
            background-color: #667eea;
            color: white;
            transform: translateX(10px);
        }

        .main-content {
            margin-left: 250px;
            padding: 30px;
        }

        .topbar {
            background: white;
            padding: 20px 30px;
            border-radius: 10px;
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        .topbar h1 {
            color: #2c3e50;
            font-size: 24px;
        }

        .form-container {
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            max-width: 600px;
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-group label {
            display: block;
            margin-bottom: 10px;
            font-weight: 600;
            color: #2c3e50;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 12px;
            border: 2px solid #ecf0f1;
            border-radius: 8px;
            font-size: 14px;
            transition: all 0.3s;
            background: #f8f9fa;
        }

        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: #667eea;
            background: white;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .info-box {
            background: #f0f7ff;
            border-left: 4px solid #667eea;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            font-size: 14px;
            color: #2c3e50;
        }

        .info-box strong {
            display: block;
            margin-bottom: 5px;
        }

        .buttons {
            display: flex;
            gap: 15px;
            margin-top: 30px;
        }

        .btn {
            flex: 1;
            padding: 14px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .btn-save {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .btn-save:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.4);
        }

        .btn-cancel {
            background: #ecf0f1;
            color: #2c3e50;
        }

        .btn-cancel:hover {
            background: #bdc3c7;
        }

        .success-message {
            background: #d4edda;
            border-left: 4px solid #27ae60;
            color: #155724;
            padding: 12px 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }

            .main-content {
                margin-left: 0;
            }

            .row {
                grid-template-columns: 1fr;
            }

            .buttons {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>

<div class="sidebar">
    <h3>⚙️ ADMIN PANEL</h3>
    <ul class="sidebar-menu">
        <li><a href="/admin/dashboard">📊 Dashboard</a></li>
        <li><a href="/admin/mobil">🚗 Data Mobil</a></li>
        <li><a href="/admin/pesanan">📋 Data Pesanan</a></li>
        <li><a href="/logout" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">🚪 Logout</a></li>
    </ul>
</div>

<div class="main-content">
    <div class="topbar">
        <h1>✏️ Edit Pesanan</h1>
    </div>

    <div class="form-container">
        @if ($errors->any())
            <div style="background: #ffe5e5; border-left: 4px solid #e74c3c; color: #c0392b; padding: 12px 15px; border-radius: 5px; margin-bottom: 20px;">
                <strong>❌ Terjadi Kesalahan:</strong>
                @foreach ($errors->all() as $error)
                    <div>• {{ $error }}</div>
                @endforeach
            </div>
        @endif

        <div class="info-box">
            <strong>👤 Pelanggan: {{ $pesanan->user->nama }}</strong>
            <div>📧 Email: {{ $pesanan->user->email }}</div>
        </div>

        <form action="/admin/pesanan/{{ $pesanan->id }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="mobil_id">🚗 Pilih Mobil</label>
                <select id="mobil_id" name="mobil_id" required onchange="updatePrice()">
                    <option value="">-- Pilih Mobil --</option>
                    @foreach($mobils as $mobil)
                        <option value="{{ $mobil->id }}" data-price="{{ $mobil->harga_per_hari }}" {{ $pesanan->mobil_id === $mobil->id ? 'selected' : '' }}>
                            {{ $mobil->nama_mobil }} - Rp {{ number_format($mobil->harga_per_hari) }} / hari
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="row">
                <div class="form-group">
                    <label for="tanggal_mulai">📅 Tanggal Mulai</label>
                    <input type="date" id="tanggal_mulai" name="tanggal_mulai" value="{{ $pesanan->tanggal_mulai }}" required onchange="updatePrice()">
                </div>

                <div class="form-group">
                    <label for="tanggal_selesai">📅 Tanggal Selesai</label>
                    <input type="date" id="tanggal_selesai" name="tanggal_selesai" value="{{ $pesanan->tanggal_selesai }}" required onchange="updatePrice()">
                </div>
            </div>

            <div class="form-group">
                <label for="status">✅ Status</label>
                <select id="status" name="status" required>
                    <option value="menunggu" {{ $pesanan->status === 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                    <option value="disetujui" {{ $pesanan->status === 'disetujui' ? 'selected' : '' }}>Disetujui</option>
                </select>
            </div>

            <div class="form-group">
                <label>💰 Total Harga</label>
                <input type="text" id="total_harga_display" value="Rp {{ number_format($pesanan->total_harga) }}" readonly style="background: #ecf0f1; cursor: not-allowed;">
                <input type="hidden" name="total_harga" id="total_harga" value="{{ $pesanan->total_harga }}">
            </div>

            <form id="logout-form" action="/logout" method="POST" style="display: none;">
                @csrf
            </form>

            <div class="buttons">
                <button type="submit" class="btn btn-save">💾 Simpan Perubahan</button>
                <a href="/admin/pesanan" class="btn btn-cancel" style="text-decoration: none; display: flex; align-items: center; justify-content: center;">⬅️ Kembali</a>
            </div>
        </form>
    </div>
</div>

<script>
function updatePrice() {
    const mobilSelect = document.getElementById('mobil_id');
    const tanggalMulai = document.getElementById('tanggal_mulai');
    const tanggalSelesai = document.getElementById('tanggal_selesai');
    
    const selectedOption = mobilSelect.options[mobilSelect.selectedIndex];
    const hargaPerHari = parseInt(selectedOption.getAttribute('data-price')) || 0;
    
    if (tanggalMulai.value && tanggalSelesai.value && hargaPerHari > 0) {
        const mulai = new Date(tanggalMulai.value);
        const selesai = new Date(tanggalSelesai.value);
        
        if (selesai >= mulai) {
            const hari = Math.ceil((selesai - mulai) / (1000 * 60 * 60 * 24)) + 1;
            const total = hari * hargaPerHari;
            
            document.getElementById('total_harga').value = total;
            document.getElementById('total_harga_display').value = 'Rp ' + total.toLocaleString('id-ID');
        }
    }
}
</script>

</body>
</html>
