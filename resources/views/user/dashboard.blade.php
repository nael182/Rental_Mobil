<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Pelanggan</title>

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
            font-size: 28px;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .user-info span {
            color: #2c3e50;
            font-weight: 500;
        }

        .logout-btn {
            padding: 10px 20px;
            background-color: #e74c3c;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background 0.3s;
            font-size: 14px;
        }

        .logout-btn:hover {
            background-color: #c0392b;
        }

        .welcome-container {
            background: white;
            padding: 40px;
            border-radius: 10px;
            margin-bottom: 30px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        .welcome-container h2 {
            color: #2c3e50;
            margin-bottom: 15px;
            font-size: 26px;
        }

        .welcome-container p {
            color: #7f8c8d;
            font-size: 16px;
            line-height: 1.6;
        }

        .quick-actions {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 25px;
        }

        .action-card {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            border-top: 5px solid #667eea;
            transition: all 0.3s;
            cursor: pointer;
        }

        .action-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }

        .action-card a {
            text-decoration: none;
            display: block;
        }

        .action-icon {
            font-size: 50px;
            margin-bottom: 15px;
        }

        .action-card h3 {
            color: #2c3e50;
            margin-bottom: 10px;
            font-size: 20px;
        }

        .action-card p {
            color: #7f8c8d;
            font-size: 14px;
            line-height: 1.6;
        }

        .action-card:nth-child(2) {
            border-top-color: #27ae60;
        }

        .action-card:nth-child(3) {
            border-top-color: #f39c12;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-top: 30px;
        }

        .stat-box {
            background: #ecf0f1;
            padding: 20px;
            border-radius: 8px;
            text-align: center;
        }

        .stat-number {
            font-size: 32px;
            color: #667eea;
            font-weight: bold;
            margin: 10px 0;
        }

        .stat-label {
            color: #7f8c8d;
            font-size: 14px;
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

            .topbar {
                flex-direction: column;
                text-align: center;
                gap: 15px;
            }

            .sidebar-menu {
                display: flex;
                flex-wrap: wrap;
                justify-content: center;
                gap: 10px;
            }

            .sidebar-menu li {
                margin: 0;
            }
        }
    </style>
</head>
<body>

<div class="sidebar">
    <h3>👤 PELANGGAN</h3>
    <ul class="sidebar-menu">
        <li><a href="/">🏠 Dashboard</a></li>
        <li><a href="/pesan">🚗 Pesan Mobil</a></li>
        <li><a href="/riwayat">📋 Riwayat</a></li>
        <li><a href="/logout" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">🚪 Logout</a></li>
    </ul>
</div>

<div class="main-content">
    <div class="topbar">
        <h1>Dashboard Pelanggan</h1>
        <div class="user-info">
            <span>👤 {{ auth()->user()->nama }}</span>
            <form id="logout-form" action="/logout" method="POST" style="display: none;">
                @csrf
            </form>
            <button class="logout-btn" onclick="document.getElementById('logout-form').submit();">Logout</button>
        </div>
    </div>

    <div class="welcome-container">
        <h2>Selamat datang, {{ auth()->user()->nama }}! 👋</h2>
        <p>Nikmati pengalaman menyewa mobil yang mudah dan terpercaya. Pilih mobil favorit Anda dan pesan sekarang untuk petualangan Anda berikutnya!</p>
    </div>

    <div class="quick-actions">
        <div class="action-card">
            <a href="/pesan">
                <div class="action-icon">🚗</div>
                <h3>Pesan Mobil</h3>
                <p>Cari dan pesan mobil impian Anda dengan harga terjangkau</p>
            </a>
        </div>

        <div class="action-card">
            <a href="/riwayat">
                <div class="action-icon">📋</div>
                <h3>Riwayat Pesanan</h3>
                <p>Lihat semua riwayat pesanan dan status rental Anda</p>
            </a>
        </div>

        <div class="action-card">
            <a href="/status">
                <div class="action-icon">🔔</div>
                <h3>Status Penyewaan</h3>
                <p>Lihat status pemesanan aktif Anda (menunggu/disetujui)</p>
            </a>
        </div>

        <div class="action-card">
            <a href="/pesan">
                <div class="action-icon">💬</div>
                <h3>Hubungi Kami</h3>
                <p>Butuh bantuan? Hubungi tim customer service kami</p>
            </a>
        </div>
    </div>

    <div class="stats">
        <div class="stat-box">
            <div class="stat-label">Pesanan Aktif</div>
            <div class="stat-number">{{ $pesananAktif }}</div>
        </div>
        <div class="stat-box">
            <div class="stat-label">Total Pesanan</div>
            <div class="stat-number">{{ $totalPesanan }}</div>
        </div>
        <div class="stat-box">
            <div class="stat-label">Mobil Tersedia</div>
            <div class="stat-number">{{ $mobilTersedia }}</div>
        </div>
    </div>

    <div style="margin-top:30px;">
        <div style="background:white;padding:20px;border-radius:10px;box-shadow:0 6px 18px rgba(0,0,0,0.06);">
            <h3 style="margin-bottom:12px;color:#2c3e50">Riwayat Terbaru</h3>
            @if(isset($recentPesanan) && $recentPesanan->count() > 0)
                <table style="width:100%;border-collapse:collapse">
                    <thead>
                        <tr style="text-align:left;color:#7f8c8d;font-size:13px">
                                <th style="padding:8px">Mobil</th>
                                <th style="padding:8px">Tanggal</th>
                                <th style="padding:8px">Total</th>
                                <th style="padding:8px">Status</th>
                            </tr>
                    </thead>
                    <tbody>
                        @foreach($recentPesanan as $rp)
                        <tr>
                                <td style="padding:8px;display:flex;align-items:center;gap:10px">
                                    @if(isset($rp->mobil) && !empty($rp->mobil->image))
                                        <img src="{{ asset('uploads/'.$rp->mobil->image) }}" alt="{{ $rp->mobil->nama_mobil }}" style="width:80px;height:50px;object-fit:cover;border-radius:6px"> 
                                    @endif
                                    <span>{{ $rp->mobil->nama_mobil ?? '-' }}</span>
                                </td>
                            <td style="padding:8px">{{ $rp->tanggal_mulai }} - {{ $rp->tanggal_selesai }}</td>
                            <td style="padding:8px">Rp {{ number_format($rp->total_harga) }}</td>
                            <td style="padding:8px">
                                @if($rp->status === 'disetujui')
                                    <span style="background:#d4edda;color:#155724;padding:6px 10px;border-radius:12px;font-weight:600">Disetujui</span>
                                @else
                                    <span style="background:#fff3cd;color:#856404;padding:6px 10px;border-radius:12px;font-weight:600">Menunggu</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div style="color:#7f8c8d">Belum ada pesanan terbaru.</div>
            @endif
        </div>
    </div>
</div>

</body>
</html>
