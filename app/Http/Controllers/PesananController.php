<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mobil;
use App\Models\Pesanan;

class PesananController extends Controller
{
    public function form(Request $request)
    {
        $mobils = Mobil::where('status', 'tersedia')->get();
        $selected = $request->query('mobil_id');
        return view('user.pesan', compact('mobils', 'selected'));
    }

    public function store(Request $request)
    {
        $hari = (strtotime($request->tanggal_selesai)
              - strtotime($request->tanggal_mulai)) / 86400;

        if ($hari < 1) {
            return back()->with('error', 'Tanggal tidak valid');
        }

        $mobil = Mobil::findOrFail($request->mobil_id);
        $total = $hari * $mobil->harga_per_hari;

        Pesanan::create([
            'user_id' => auth()->id(),
            'mobil_id' => $mobil->id,
            'tanggal_mulai' => $request->tanggal_mulai,
            'tanggal_selesai' => $request->tanggal_selesai,
            'total_harga' => $total,
        ]);

        // update status mobil
        $mobil->update(['status' => 'disewa']);

        return redirect('/riwayat')->with('success', 'Pesanan berhasil');
    }

    public function riwayat()
    {
        $data = auth()->user()->pesanans;
        return view('user.riwayat', compact('data'));
    }

    // New: customer status page showing active rentals
    public function status()
    {
        $userId = auth()->id();
        $active = Pesanan::with('mobil')
            ->where('user_id', $userId)
            ->whereIn('status', ['menunggu', 'disetujui'])
            ->orderBy('id', 'desc')
            ->get();

        return view('user.status', compact('active'));
    }

    // Return user's orders as JSON for polling
    public function apiRiwayat()
    {
        $pesanans = Pesanan::with('mobil')
            ->where('user_id', auth()->id())
            ->orderBy('id', 'desc')
            ->get();

        return response()->json($pesanans);
    }
}
