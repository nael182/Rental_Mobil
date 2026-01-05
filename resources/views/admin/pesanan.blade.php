<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Pesanan - Admin</title>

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
            font-size: 24px;
        }

        .data-container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 15px;
            text-align: left;
            font-weight: 600;
        }

        td {
            padding: 12px 15px;
            border-bottom: 1px solid #ecf0f1;
        }

        tr:hover {
            background-color: #f8f9fa;
        }

        .status-menunggu {
            background-color: #fff3cd;
            color: #856404;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
        }

        .status-disetujui {
            background-color: #d4edda;
            color: #155724;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
        }

        .btn-setujui {
            background-color: #28a745;
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 12px;
            transition: background 0.3s;
        }

        .btn-setujui:hover {
            background-color: #218838;
        }

        .btn-setujui:disabled {
            background-color: #ccc;
            cursor: not-allowed;
        }

        .btn-edit {
            background-color: #0275d8;
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 12px;
            transition: background 0.3s;
            text-decoration: none;
            display: inline-block;
        }

        .btn-edit:hover {
            background-color: #0159a6;
        }

        .action-buttons {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .back-btn {
            margin-top: 20px;
            display: inline-block;
            text-decoration: none;
            background-color: #667eea;
            color: white;
            padding: 12px 20px;
            border-radius: 5px;
            transition: background 0.3s;
            border: none;
            font-size: 14px;
        }

        .back-btn:hover {
            background-color: #764ba2;
        }

        .empty {
            text-align: center;
            padding: 40px;
            color: #7f8c8d;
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

            .sidebar-menu {
                display: flex;
                flex-wrap: wrap;
                justify-content: center;
                gap: 10px;
            }

            .sidebar-menu li {
                margin: 0;
            }

            table {
                font-size: 12px;
            }

            th, td {
                padding: 8px;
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
        <h1>📋 Data Pesanan</h1>
    </div>

    <div class="data-container">
        @if(session('success'))
            <div style="background: #d4edda; border-left: 4px solid #27ae60; color: #155724; padding: 12px 15px; border-radius: 5px; margin-bottom: 20px;">
                ✓ {{ session('success') }}
            </div>
        @endif

        @if($pesanans->count() > 0)
            <table>
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Mobil</th>
                        <th>Tanggal</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pesanans as $p)
                    <tr>
                        <td><strong>{{ $p->user->nama }}</strong></td>
                        <td>{{ $p->mobil->nama_mobil }}</td>
                        <td>{{ $p->tanggal_mulai }} - {{ $p->tanggal_selesai }}</td>
                        <td>Rp {{ number_format($p->total_harga) }}</td>
                        <td>
                            @if($p->status === 'menunggu')
                                <span class="status-menunggu">⏳ Menunggu</span>
                            @else
                                <span class="status-disetujui">✓ Disetujui</span>
                            @endif
                        </td>
                        <td>
                            <div class="action-buttons">
                                <a href="/admin/pesanan/{{ $p->id }}/edit" class="btn-edit">✏️ Edit</a>
                                @if($p->status === 'menunggu')
                                    <form method="POST" action="/admin/pesanan/{{ $p->id }}/setujui" style="display: inline;">
                                        @csrf
                                        <button class="btn-setujui" type="submit">✓ Setujui</button>
                                    </form>
                                @elseif($p->status === 'disetujui')
                                    <form method="POST" action="/admin/pesanan/{{ $p->id }}/kembalikan" style="display: inline;" onsubmit="return confirm('Konfirmasi: kembalikan mobil dan hapus pesanan?');">
                                        @csrf
                                        <button class="btn-setujui" type="submit">🔁 Kembalikan & Hapus</button>
                                    </form>
                                @else
                                    <button class="btn-setujui" disabled>✓ Sudah Diproses</button>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <div class="empty">
                <p>Data pesanan belum tersedia</p>
            </div>
        @endif

        <form id="logout-form" action="/logout" method="POST" style="display: none;">
            @csrf
        </form>

        <a href="/admin/dashboard" class="back-btn">⬅ Kembali ke Dashboard</a>
    </div>
</div>

</body>
</html>
