<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin</title>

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

        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 25px;
            margin-bottom: 35px;
        }

        .stat-card {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            border-left: 5px solid #667eea;
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }

        .stat-card h3 {
            color: #7f8c8d;
            font-size: 14px;
            text-transform: uppercase;
            margin-bottom: 15px;
            font-weight: 600;
        }

        .stat-number {
            font-size: 36px;
            color: #667eea;
            font-weight: bold;
        }

        .stat-card.available {
            border-left-color: #27ae60;
        }

        .stat-card.available .stat-number {
            color: #27ae60;
        }

        .stat-card.orders {
            border-left-color: #f39c12;
        }

        .stat-card.orders .stat-number {
            color: #f39c12;
        }

        .quick-actions {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }

        .action-card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            transition: all 0.3s;
            cursor: pointer;
        }

        .action-card:hover {
            transform: scale(1.05);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }

        .action-card a {
            text-decoration: none;
            display: block;
        }

        .action-icon {
            font-size: 40px;
            margin-bottom: 15px;
        }

        .action-card h4 {
            color: #2c3e50;
            margin-bottom: 10px;
            font-size: 18px;
        }

        .action-card p {
            color: #7f8c8d;
            font-size: 14px;
        }

        .action-card:nth-child(1) {
            border-top: 3px solid #667eea;
        }

        .action-card:nth-child(2) {
            border-top: 3px solid #27ae60;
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
        <h1>Dashboard Admin</h1>
        <div class="user-info">
            <span>👤 {{ auth()->user()->nama }}</span>
            <form id="logout-form" action="/logout" method="POST" style="display: none;">
                @csrf
            </form>
            <button class="logout-btn" onclick="document.getElementById('logout-form').submit();">Logout</button>
        </div>
    </div>

    <div class="stats-container">
        <div class="stat-card">
            <h3>Total Mobil</h3>
            <div class="stat-number">{{ $totalMobil }}</div>
        </div>

        <div class="stat-card available">
            <h3>Mobil Tersedia</h3>
            <div class="stat-number">{{ $mobilTersedia }}</div>
        </div>

        <div class="stat-card orders">
            <h3>Total Pesanan</h3>
            <div class="stat-number">{{ $totalPesanan }}</div>
        </div>
    </div>

    <div class="quick-actions">
        <div class="action-card">
            <a href="/admin/mobil">
                <div class="action-icon">🚗</div>
                <h4>Kelola Mobil</h4>
                <p>Lihat dan kelola daftar kendaraan</p>
            </a>
        </div>

        <div class="action-card">
            <a href="/admin/pesanan">
                <div class="action-icon">📋</div>
                <h4>Kelola Pesanan</h4>
                <p>Lihat dan setujui pesanan baru</p>
            </a>
        </div>
    </div>
</div>

</body>
</html>