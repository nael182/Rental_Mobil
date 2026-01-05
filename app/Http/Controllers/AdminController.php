<?php

namespace App\Http\Controllers;

use App\Models\Mobil;
use App\Models\Pesanan;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function home()
    {
        // Check role dan redirect ke view yang sesuai
        if (auth()->user()->role === 'admin') {
            return $this->dashboard();
        } else {
            // User dashboard
            $userId = auth()->user()->id;
            return view('user.dashboard', [
                'pesananAktif' => Pesanan::where('user_id', $userId)->where('status', 'disetujui')->count(),
                'totalPesanan' => Pesanan::where('user_id', $userId)->count(),
                'mobilTersedia' => Mobil::where('status', 'tersedia')->count(),
                'recentPesanan' => Pesanan::with('mobil')->where('user_id', $userId)->orderBy('id', 'desc')->limit(5)->get()
            ]);
        }
    }

    public function dashboard()
    {
        if (auth()->check() && auth()->user()->role !== 'admin') {
            return redirect('/')->with('error', 'Akses ditolak.');
        }

        return view('admin.dashboard', [
            'totalMobil' => Mobil::count(),
            'mobilTersedia' => Mobil::where('status','tersedia')->count(),
            'totalPesanan' => Pesanan::count()
        ]);
    }

    public function mobil()
    {
        if (auth()->check() && auth()->user()->role !== 'admin') {
            return redirect('/')->with('error', 'Akses ditolak.');
        }

        $mobils = Mobil::all();
        return view('admin.mobil', compact('mobils'));
    }

    public function createMobil()
    {
        if (auth()->check() && auth()->user()->role !== 'admin') {
            return redirect('/')->with('error', 'Akses ditolak.');
        }

        return view('admin.create_mobil');
    }

    public function editMobil($id)
    {
        if (auth()->check() && auth()->user()->role !== 'admin') {
            return redirect('/')->with('error', 'Akses ditolak.');
        }

        $mobil = Mobil::findOrFail($id);
        return view('admin.edit_mobil', compact('mobil'));
    }

    public function updateMobil(Request $request, $id)
    {
        if (auth()->check() && auth()->user()->role !== 'admin') {
            return redirect('/')->with('error', 'Akses ditolak.');
        }

        $mobil = Mobil::findOrFail($id);

        $data = $request->validate([
            'nama_mobil' => 'required|string|max:255',
            'plat_nomor' => 'required|string|max:100',
            'harga_per_hari' => 'required|numeric|min:0',
            'image' => 'nullable|image|max:2048',
            'deskripsi' => 'nullable|string'
        ]);

        // Handle new image upload
        if ($request->hasFile('image')) {
            // delete old file
            if (!empty($mobil->image)) {
                $old = public_path('uploads/' . $mobil->image);
                if (file_exists($old)) {
                    @unlink($old);
                }
            }
            $file = $request->file('image');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads'), $filename);
            $data['image'] = $filename;
        }

        $mobil->update($data);

        return redirect('/admin/mobil')->with('success', 'Informasi mobil berhasil diperbarui.');
    }

    public function storeMobil(Request $request)
    {
        if (auth()->check() && auth()->user()->role !== 'admin') {
            return redirect('/')->with('error', 'Akses ditolak.');
        }

        $data = $request->validate([
            'nama_mobil' => 'required|string|max:255',
            'plat_nomor' => 'required|string|max:100',
            'harga_per_hari' => 'required|numeric|min:0',
            'image' => 'nullable|image|max:2048',
            'deskripsi' => 'nullable|string'
        ]);

        $data['status'] = 'tersedia';

        // Handle image upload to public/uploads
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads'), $filename);
            $data['image'] = $filename;
        }

        Mobil::create($data);

        return redirect('/admin/mobil')->with('success', 'Mobil berhasil ditambahkan!');
    }

    public function pesanan()
    {
        if (auth()->check() && auth()->user()->role !== 'admin') {
            return redirect('/')->with('error', 'Akses ditolak.');
        }

        return view('admin.pesanan', [
            'pesanans' => Pesanan::with('user','mobil')->get()
        ]);
    }

    public function setujui($id)
    {
        if (auth()->check() && auth()->user()->role !== 'admin') {
            return redirect('/')->with('error', 'Akses ditolak.');
        }

        $pesanan = Pesanan::findOrFail($id);
        $pesanan->update(['status'=>'disetujui']);
        $pesanan->mobil->update(['status'=>'disewa']);

        return redirect('/admin/pesanan')->with('success', 'Pesanan berhasil disetujui!');
    }

    public function editPesanan($id)
    {
        if (auth()->check() && auth()->user()->role !== 'admin') {
            return redirect('/')->with('error', 'Akses ditolak.');
        }

        $pesanan = Pesanan::with('user', 'mobil')->findOrFail($id);
        $mobils = Mobil::all();
        
        return view('admin.edit_pesanan', compact('pesanan', 'mobils'));
    }

    public function updatePesanan($id)
    {
        if (auth()->check() && auth()->user()->role !== 'admin') {
            return redirect('/')->with('error', 'Akses ditolak.');
        }

        $pesanan = Pesanan::findOrFail($id);
        
        $data = request()->validate([
            'mobil_id' => 'required|exists:mobil,id',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after:tanggal_mulai',
            'status' => 'required|in:menunggu,disetujui'
        ]);

        // Hitung harga berdasarkan tanggal dan mobil
        $mobil = Mobil::findOrFail($data['mobil_id']);
        $tanggal_mulai = new \DateTime($data['tanggal_mulai']);
        $tanggal_selesai = new \DateTime($data['tanggal_selesai']);
        $hari = $tanggal_selesai->diff($tanggal_mulai)->days + 1;
        $total_harga = $hari * $mobil->harga_per_hari;

        $data['total_harga'] = $total_harga;

        // Update pesanan
        $pesanan->update($data);

        // Jika status berubah menjadi disetujui, ubah status mobil
        if ($data['status'] === 'disetujui') {
            $mobil->update(['status' => 'disewa']);
        }

        return redirect('/admin/pesanan')->with('success', 'Pesanan berhasil diperbarui!');
    }

    public function kembalikanPesanan($id)
    {
        if (auth()->check() && auth()->user()->role !== 'admin') {
            return redirect('/')->with('error', 'Akses ditolak.');
        }

        $pesanan = Pesanan::findOrFail($id);

        // Set mobil kembali tersedia
        $mobil = $pesanan->mobil;
        if ($mobil) {
            $mobil->update(['status' => 'tersedia']);
        }

        // Hapus pesanan
        $pesanan->delete();

        return redirect('/admin/pesanan')->with('success', 'Pesanan dikembalikan dan dihapus.');
    }

    public function destroyMobil($id)
    {
        if (auth()->check() && auth()->user()->role !== 'admin') {
            return redirect('/')->with('error', 'Akses ditolak.');
        }

        $mobil = Mobil::findOrFail($id);

        // Delete image file if exists
        if (!empty($mobil->image)) {
            $path = public_path('uploads/' . $mobil->image);
            if (file_exists($path)) {
                @unlink($path);
            }
        }

        $mobil->delete();

        return redirect('/admin/mobil')->with('success', 'Mobil berhasil dihapus.');
    }
}

