<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Status Penyewaan Saya</title>
    <style>
        body{font-family:Segoe UI, Tahoma, Geneva, Verdana, sans-serif;padding:20px;background:#f7fafc}
        .card{background:white;padding:20px;border-radius:10px;box-shadow:0 6px 18px rgba(0,0,0,0.06);max-width:1000px;margin:auto}
        table{width:100%;border-collapse:collapse}
        th,td{padding:12px;text-align:left;border-bottom:1px solid #eef2ff}
        .badge{padding:6px 10px;border-radius:12px;font-weight:600}
        .badge.menunggu{background:#fff3cd;color:#856404}
        .badge.disetujui{background:#d4edda;color:#155724}
        .note{font-size:13px;color:#6b7280;margin-bottom:12px}
        .car-img{width:120px;height:70px;object-fit:cover;border-radius:6px}
        .empty{color:#6b7280;padding:20px;text-align:center}
    </style>
</head>
<body>
<div class="card">
    <h2>Status Penyewaan Saya</h2>
    <p class="note">Halaman ini menampilkan pesanan yang sedang menunggu persetujuan atau sudah disetujui. Akan diperbarui otomatis setiap 5 detik.</p>

    <table id="status-table">
        <thead>
            <tr>
                <th>Mobil</th>
                <th>Tanggal</th>
                <th>Total</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @if($active->count() > 0)
                @foreach($active as $p)
                    <tr>
                        <td style="display:flex;gap:10px;align-items:center">
                            @if(isset($p->mobil) && !empty($p->mobil->image))
                                <img src="{{ asset('uploads/'.$p->mobil->image) }}" class="car-img" alt="{{ $p->mobil->nama_mobil }}">
                            @endif
                            <div>
                                <div style="font-weight:700">{{ $p->mobil->nama_mobil ?? '-' }}</div>
                                <div style="font-size:12px;color:#6b7280">Plat: {{ $p->mobil->plat_nomor ?? '-' }}</div>
                            </div>
                        </td>
                        <td>{{ $p->tanggal_mulai }} - {{ $p->tanggal_selesai }}</td>
                        <td>Rp {{ number_format($p->total_harga) }}</td>
                        <td><span class="badge {{ $p->status }}">{{ ucfirst($p->status) }}</span></td>
                    </tr>
                @endforeach
            @else
                <tr><td colspan="4" class="empty">Tidak ada penyewaan aktif.</td></tr>
            @endif
        </tbody>
    </table>
</div>

<script>
async function fetchStatus(){
    try{
        const res = await fetch('/api/riwayat');
        if(!res.ok) return;
        const data = await res.json();
        const tbody = document.querySelector('#status-table tbody');
        tbody.innerHTML = '';
        const active = data.filter(d => d.status === 'menunggu' || d.status === 'disetujui');
        if(active.length === 0){
            tbody.innerHTML = '<tr><td colspan="4" class="empty">Tidak ada penyewaan aktif.</td></tr>';
            return;
        }
        active.forEach(d => {
            const tr = document.createElement('tr');
            const img = d.mobil && d.mobil.image ? `<img src="/uploads/${d.mobil.image}" class="car-img" />` : '';
            const mobil = `<td style="display:flex;gap:10px;align-items:center">${img}<div><div style="font-weight:700">${d.mobil ? d.mobil.nama_mobil : '-'} </div><div style="font-size:12px;color:#6b7280">Plat: ${d.mobil ? d.mobil.plat_nomor : '-'}</div></div></td>`;
            const tanggal = `<td>${d.tanggal_mulai} - ${d.tanggal_selesai}</td>`;
            const total = `<td>Rp ${Number(d.total_harga).toLocaleString('id-ID')}</td>`;
            const statusClass = d.status === 'disetujui' ? 'disetujui' : 'menunggu';
            const status = `<td><span class="badge ${statusClass}">${d.status.charAt(0).toUpperCase() + d.status.slice(1)}</span></td>`;
            tr.innerHTML = mobil + tanggal + total + status;
            tbody.appendChild(tr);
        });
    }catch(e){
        console.error('fetchStatus', e);
    }
}

setInterval(fetchStatus, 5000);
fetchStatus();
</script>
</body>
</html>