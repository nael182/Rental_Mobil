<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Mobil - Admin</title>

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

        .status-tersedia {
            background-color: #d4edda;
            color: #155724;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
        }

        .status-disewa {
            background-color: #f8d7da;
            color: #721c24;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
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
            cursor: pointer;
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
            <h1>🚗 Data Mobil</h1>
            <div>
                <a href="/admin/mobil/create" class="back" style="background:#667eea;">➕ Tambah Mobil</a>
            </div>
    </div>

    <div class="data-container">
            @if(session('success'))
                <div style="background: #d4edda; border-left: 4px solid #27ae60; color: #155724; padding: 12px 15px; border-radius: 5px; margin-bottom: 20px;">
                    ✓ {{ session('success') }}
                </div>
            @endif
        @if($mobils->count() > 0)
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Foto</th>
                        <th>Nama Mobil</th>
                        <th>Plat Nomor</th>
                        <th>Harga / Hari</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($mobils as $no => $mobil)
                    <tr>
                        <td>{{ $no + 1 }}</td>
                        <td>
                            @if(!empty($mobil->image))
                                <img src="{{ asset('uploads/' . $mobil->image) }}" alt="{{ $mobil->nama_mobil }}" style="width:80px;height:50px;object-fit:cover;border-radius:6px;" />
                            @else
                                —
                            @endif
                        </td>
                        <td>{{ $mobil->nama_mobil }}</td>
                        <td><strong>{{ $mobil->plat_nomor }}</strong></td>
                        <td>Rp {{ number_format($mobil->harga_per_hari) }}</td>
                        <td>
                            @if($mobil->status === 'tersedia')
                                <span class="status-tersedia">✓ Tersedia</span>
                            @else
                                <span class="status-disewa">✗ Disewa</span>
                            @endif
                        </td>
                        <td>
                            <a href="/admin/mobil/{{ $mobil->id }}/edit" style="margin-right:8px;background:#f1f5f9;padding:6px 8px;border-radius:6px;text-decoration:none;color:#111">✏️ Edit</a>
                            <form action="/admin/mobil/{{ $mobil->id }}" method="POST" style="display:inline-block;margin:0;padding:0;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('Hapus mobil ini?')" style="background:#ff6b6b;color:white;border:none;padding:6px 8px;border-radius:6px;cursor:pointer">🗑️ Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    @endforelse
                </tbody>
            </table>
        @else
            <div class="empty">
                <p>Data mobil belum tersedia</p>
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

</body>
</html>