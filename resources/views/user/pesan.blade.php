<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pesan Mobil</title>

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
            padding: 30px 20px;
        }

        .container {
            max-width: 1200px;
            margin: auto;
        }

        h2 {
            text-align: center;
            color: white;
            margin-bottom: 30px;
            font-size: 32px;
        }

        .alert {
            margin-bottom: 20px;
            padding: 12px 15px;
            border-radius: 8px;
        }

        .alert-error {
            background: #ff6b6b;
            color: white;
        }

        .alert-success {
            background: #27ae60;
            color: white;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 25px;
            margin-bottom: 30px;
        }

        .car-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 6px 20px rgba(0,0,0,0.15);
            transition: all 0.3s ease;
            cursor: pointer;
            border: 3px solid transparent;
        }

        .car-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 30px rgba(0,0,0,0.2);
        }

        .car-card.selected {
            border-color: #667eea;
            background: #f8f9ff;
        }

        .car-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
            background: #eef2ff;
        }

        .car-info {
            padding: 18px;
        }

        .car-name {
            font-size: 18px;
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 8px;
        }

        .car-plat {
            font-size: 12px;
            color: #7f8c8d;
            margin-bottom: 10px;
        }

        .car-price {
            font-size: 20px;
            font-weight: 700;
            color: #667eea;
            margin-bottom: 10px;
        }

        .car-desc {
            font-size: 13px;
            color: #6b7280;
            line-height: 1.5;
            margin-bottom: 10px;
        }

        .booking-form {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.15);
            max-width: 600px;
            margin: auto;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-weight: 600;
            margin-bottom: 8px;
            color: #2c3e50;
        }

        .form-group input {
            width: 100%;
            padding: 12px;
            border: 2px solid #eef2ff;
            border-radius: 8px;
            font-size: 14px;
            transition: border 0.3s;
        }

        .form-group input:focus {
            outline: none;
            border-color: #667eea;
        }

        .selected-car {
            background: #f8f9ff;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 15px;
            border-left: 4px solid #667eea;
        }

        .selected-car-name {
            font-weight: 700;
            color: #2c3e50;
        }

        .submit-btn {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: 700;
            font-size: 16px;
            cursor: pointer;
            transition: transform 0.2s;
        }

        .submit-btn:hover {
            transform: scale(1.02);
        }

        .back-link {
            text-align: center;
            margin-top: 20px;
        }

        .back-link a {
            color: white;
            text-decoration: none;
            font-weight: 500;
        }

        @media (max-width: 768px) {
            .grid {
                grid-template-columns: 1fr;
            }

            h2 {
                font-size: 24px;
            }

            .booking-form {
                padding: 20px;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <h2>🚗 Pesan Mobil Impian Anda</h2>

    @if(session('error'))
        <div class="alert alert-error">
            {{ session('error') }}
        </div>
    @endif

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="grid">
        @forelse($mobils as $mobil)
            <div class="car-card" onclick="selectCar({{ $mobil->id }})">
                @if(!empty($mobil->image))
                    <img src="{{ asset('uploads/'.$mobil->image) }}" alt="{{ $mobil->nama_mobil }}" class="car-image">
                @else
                    <div class="car-image" style="display:flex;align-items:center;justify-content:center;color:#ccc">No Image</div>
                @endif
                <div class="car-info">
                    <div class="car-name">{{ $mobil->nama_mobil }}</div>
                    <div class="car-plat">📍 {{ $mobil->plat_nomor }}</div>
                    <div class="car-price">Rp {{ number_format($mobil->harga_per_hari) }} / hari</div>
                    @if(!empty($mobil->deskripsi))
                        <div class="car-desc">{{ \Illuminate\Support\Str::limit($mobil->deskripsi, 100) }}</div>
                    @endif
                </div>
            </div>
        @empty
            <div style="color:white;font-size:18px;text-align:center;padding:40px">Tidak ada mobil tersedia saat ini</div>
        @endforelse
    </div>

    <form action="/pesan" method="POST" class="booking-form">
        @csrf

        <div id="selected-car-display"></div>

        <div class="form-group">
            <label>Pilih Mobil</label>
            <select name="mobil_id" id="mobil_id" required style="width:100%;padding:12px;border:2px solid #eef2ff;border-radius:8px">
                <option value="">-- Pilih Mobil --</option>
                @foreach($mobils as $mobil)
                    <option value="{{ $mobil->id }}" data-name="{{ $mobil->nama_mobil }}" data-price="{{ $mobil->harga_per_hari }}" {{ isset($selected) && $selected == $mobil->id ? 'selected' : '' }}>
                        {{ $mobil->nama_mobil }} - Rp {{ number_format($mobil->harga_per_hari) }} / hari
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Tanggal Mulai</label>
            <input type="date" name="tanggal_mulai" required>
        </div>

        <div class="form-group">
            <label>Tanggal Selesai</label>
            <input type="date" name="tanggal_selesai" required>
        </div>

        <button type="submit" class="submit-btn">✓ Pesan Sekarang</button>
    </form>

    <div class="back-link">
        <a href="/">⬅ Kembali ke Dashboard</a>
    </div>
</div>

<script>
function selectCar(mobilId) {
    document.getElementById('mobil_id').value = mobilId;
    updateSelectedDisplay();
    document.querySelector('.booking-form').scrollIntoView({ behavior: 'smooth' });
}

document.getElementById('mobil_id').addEventListener('change', updateSelectedDisplay);

function updateSelectedDisplay() {
    const select = document.getElementById('mobil_id');
    const selectedOption = select.options[select.selectedIndex];
    const display = document.getElementById('selected-car-display');

    if (selectedOption.value) {
        display.innerHTML = `
            <div class="selected-car">
                <div class="selected-car-name">✓ Mobil Terpilih: ${selectedOption.getAttribute('data-name')}</div>
            </div>
        `;
    } else {
        display.innerHTML = '';
    }
}

// Initialize on page load
updateSelectedDisplay();
</script>

</body>
</html>