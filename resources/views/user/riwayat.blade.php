<!DOCTYPE html>
<html lang="id">
<head>
	<meta charset="UTF-8">
	<title>Riwayat Pesanan</title>
	<style>
		body{font-family:Segoe UI, Tahoma, Geneva, Verdana, sans-serif;padding:20px;background:#f7fafc}
		.card{background:white;padding:20px;border-radius:10px;box-shadow:0 6px 18px rgba(0,0,0,0.06)}
		table{width:100%;border-collapse:collapse}
		th,td{padding:12px;text-align:left;border-bottom:1px solid #eef2ff}
		.badge{padding:6px 10px;border-radius:12px;font-weight:600}
		.badge.menunggu{background:#fff3cd;color:#856404}
		.badge.disetujui{background:#d4edda;color:#155724}
		.note{font-size:13px;color:#6b7280;margin-bottom:12px}
	</style>
</head>
<body>
<div class="card">
	<h2>Riwayat Pesanan</h2>
	<p class="note">Halaman akan memeriksa pembaruan status setiap 5 detik. Jika admin menyetujui pesanan, status akan berubah otomatis di sini.</p>

	<table id="orders-table">
		<thead>
			<tr>
					<th>Mobil</th>
					<th>Tanggal</th>
					<th>Total</th>
					<th>Status</th>
				</tr>
		</thead>
		<tbody>
			@foreach($data as $d)
			<tr>
					<td style="display:flex;align-items:center;gap:8px">
						@if(isset($d->mobil) && !empty($d->mobil->image))
							<img src="{{ asset('uploads/'.$d->mobil->image) }}" style="width:80px;height:50px;object-fit:cover;border-radius:6px" alt="{{ $d->mobil->nama_mobil }}" />
						@endif
						<span>{{ $d->mobil->nama_mobil }}</span>
					</td>
				<td>{{ $d->tanggal_mulai }} - {{ $d->tanggal_selesai }}</td>
				<td>Rp {{ number_format($d->total_harga) }}</td>
				<td><span class="badge {{ $d->status }}">{{ ucfirst($d->status) }}</span></td>
			</tr>
			@endforeach
		</tbody>
	</table>
</div>

<script>
async function fetchRiwayat(){
	try{
		const res = await fetch('/api/riwayat');
		if(!res.ok) return;
		const data = await res.json();
		const tbody = document.querySelector('#orders-table tbody');
		tbody.innerHTML = '';
		data.forEach(d => {
				const tr = document.createElement('tr');
				const mobilName = d.mobil ? d.mobil.nama_mobil : '—';
				const mobilImg = (d.mobil && d.mobil.image) ? `<img src="/uploads/${d.mobil.image}" style="width:80px;height:50px;object-fit:cover;border-radius:6px" />` : '';
				const mobil = `<td style="display:flex;align-items:center;gap:8px">${mobilImg}<span>${mobilName}</span></td>`;
				const tanggal = `<td>${d.tanggal_mulai} - ${d.tanggal_selesai}</td>`;
				const total = `<td>Rp ${Number(d.total_harga).toLocaleString('id-ID')}</td>`;
				const statusClass = d.status === 'disetujui' ? 'disetujui' : 'menunggu';
				const status = `<td><span class="badge ${statusClass}">${d.status.charAt(0).toUpperCase() + d.status.slice(1)}</span></td>`;
				tr.innerHTML = mobil + tanggal + total + status;
				tbody.appendChild(tr);
		});
	}catch(e){
		console.error('fetchRiwayat error', e);
	}
}

// Poll every 5 seconds
setInterval(fetchRiwayat, 5000);
// initial
fetchRiwayat();
</script>
</body>
</html>
